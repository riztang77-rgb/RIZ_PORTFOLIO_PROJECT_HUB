<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json; charset=utf-8');

$cfg = require __DIR__ . '/../config/verification.php';
$action = $_POST['action'] ?? '';
$jamaahId = (int)($_POST['jamaah_id'] ?? 0);
$type = $_POST['type'] ?? '';

function jsonOut(bool $ok, string $message, array $extra = []): void {
    echo json_encode(array_merge(['ok' => $ok, 'message' => $message], $extra));
    exit;
}

if ($jamaahId <= 0 || !in_array($type, ['email','phone'], true)) {
    jsonOut(false, 'Data verifikasi tidak valid.');
}

$stmt = $pdo->prepare('SELECT id, nama_lengkap, email, no_hp, email_verified_at, phone_verified_at FROM jamaah WHERE id = ?');
$stmt->execute([$jamaahId]);
$j = $stmt->fetch();
if (!$j) jsonOut(false, 'Data jamaah tidak ditemukan.');

$column = $type === 'email' ? 'email' : 'no_hp';
$value = trim((string)$j[$column]);
if ($value === '') jsonOut(false, $type === 'email' ? 'Gmail wajib diisi.' : 'Nomor WhatsApp wajib diisi.');

if ($type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
    jsonOut(false, 'Format email tidak valid.');
}
if ($type === 'email' && !preg_match('/@gmail\.com$/i', $value)) {
    jsonOut(false, 'Untuk verifikasi ini gunakan alamat Gmail (@gmail.com).');
}

if ($type === 'phone') {
    $digits = preg_replace('/\D+/', '', $value);
    if (str_starts_with($digits, '0')) $digits = '62' . substr($digits, 1);
    if (str_starts_with($digits, '8')) $digits = '62' . $digits;
    if (!preg_match('/^62\d{8,15}$/', $digits)) {
        jsonOut(false, 'Nomor WhatsApp tidak valid. Contoh: 081234567890.');
    }
    $value = $digits;
}

$verifiedAt = $type === 'email' ? $j['email_verified_at'] : $j['phone_verified_at'];
if ($verifiedAt) jsonOut(true, ucfirst($type) . ' sudah terverifikasi.', ['verified' => true]);

// Tabel OTP dibuat melalui database.sql / database_update_verifikasi.sql.
$check = $pdo->prepare('SELECT * FROM verification_codes WHERE jamaah_id = ? AND type = ? AND used_at IS NULL ORDER BY id DESC LIMIT 1');
$check->execute([$jamaahId, $type]);
$existing = $check->fetch();

if ($action === 'send') {
    if ($existing && strtotime($existing['created_at']) + (int)$cfg['resend_cooldown_seconds'] > time()) {
        $wait = (strtotime($existing['created_at']) + (int)$cfg['resend_cooldown_seconds']) - time();
        jsonOut(false, "Tunggu {$wait} detik sebelum meminta OTP baru.");
    }

    $otp = (string)random_int(100000, 999999);
    $hash = password_hash($otp, PASSWORD_DEFAULT);
    $expires = date('Y-m-d H:i:s', time() + ((int)$cfg['otp_expire_minutes'] * 60));

    $message = "Kode verifikasi Haji Modern untuk {$j['nama_lengkap']}: {$otp}. Kode berlaku {$cfg['otp_expire_minutes']} menit. Jangan berikan kode ini kepada siapa pun.";

    if ($type === 'email') {
        if (!$cfg['mail']['enabled']) jsonOut(false, 'Pengiriman Gmail belum diaktifkan.');
        $sent = sendSmtpMail($cfg['mail'], $value, 'Kode Verifikasi Haji Modern', $message);
        if (!$sent) jsonOut(false, 'Kode tidak terkirim ke Gmail. Cek username, App Password Gmail, SMTP, dan ekstensi OpenSSL PHP.');
    } else {
        if (!$cfg['whatsapp']['enabled']) jsonOut(false, 'Pengiriman WhatsApp belum diaktifkan.');
        $sent = sendWhatsApp($cfg['whatsapp'], $value, $message);
        if (!$sent) jsonOut(false, 'Kode tidak terkirim ke WhatsApp. Cek token provider WhatsApp API dan nomor tujuan.');
    }

    // Simpan OTP hanya setelah provider menyatakan pengiriman berhasil.
    $pdo->prepare('UPDATE verification_codes SET used_at = NOW() WHERE jamaah_id = ? AND type = ? AND used_at IS NULL')
        ->execute([$jamaahId, $type]);
    $stmt = $pdo->prepare('INSERT INTO verification_codes (jamaah_id, type, destination, code_hash, expires_at, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$jamaahId, $type, $value, $hash, $expires]);

    jsonOut(true, 'Kode verifikasi berhasil dikirim. Cek ' . ($type === 'email' ? 'Gmail' : 'WhatsApp') . ' Anda.', ['expires_in' => (int)$cfg['otp_expire_minutes'] * 60]);
}

if ($action === 'verify') {
    $otp = trim($_POST['otp'] ?? '');
    if (!preg_match('/^\d{6}$/', $otp)) jsonOut(false, 'Masukkan OTP 6 digit.');
    if (!$existing) jsonOut(false, 'OTP tidak ditemukan. Silakan minta OTP baru.');
    if (strtotime($existing['expires_at']) < time()) jsonOut(false, 'OTP sudah kedaluwarsa. Silakan minta OTP baru.');
    if (!password_verify($otp, $existing['code_hash'])) jsonOut(false, 'OTP salah.');

    $updateColumn = $type === 'email' ? 'email_verified_at' : 'phone_verified_at';
    $pdo->beginTransaction();
    try {
        $pdo->prepare("UPDATE jamaah SET {$updateColumn} = NOW() WHERE id = ?")->execute([$jamaahId]);
        $pdo->prepare('UPDATE verification_codes SET used_at = NOW() WHERE id = ?')->execute([$existing['id']]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        jsonOut(false, 'Verifikasi gagal disimpan.');
    }

    jsonOut(true, ucfirst($type) . ' berhasil diverifikasi.', ['verified' => true]);
}

jsonOut(false, 'Aksi tidak dikenal.');

function sendWhatsApp(array $cfg, string $target, string $message): bool {
    $ch = curl_init($cfg['endpoint']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['target' => $target, 'message' => $message]),
        CURLOPT_HTTPHEADER => ['Authorization: ' . $cfg['token'], 'Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $response = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($response === false || $http < 200 || $http >= 300) return false;
    $json = json_decode($response, true);
    return is_array($json) ? (($json['status'] ?? false) === true || ($json['detail'] ?? '') === 'success') : true;
}

function sendSmtpMail(array $cfg, string $to, string $subject, string $body): bool {
    $socket = @stream_socket_client('tcp://' . $cfg['host'] . ':' . $cfg['port'], $errno, $errstr, 15, STREAM_CLIENT_CONNECT);
    if (!$socket) return false;
    stream_set_timeout($socket, 15);
    $read = function() use ($socket) { $data = ''; while (($line = fgets($socket)) !== false) { $data .= $line; if (isset($line[3]) && $line[3] === ' ') break; } return $data; };
    $cmd = function(string $command, array $codes) use ($socket, $read): bool { fwrite($socket, $command . "\r\n"); $reply = $read(); $code = (int)substr($reply, 0, 3); return in_array($code, $codes, true); };
    if (!in_array((int)substr($read(), 0, 3), [220], true)) { fclose($socket); return false; }
    if (!$cmd('EHLO localhost', [250])) { fclose($socket); return false; }
    if (!$cmd('STARTTLS', [220])) { fclose($socket); return false; }
    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) { fclose($socket); return false; }
    if (!$cmd('EHLO localhost', [250])) { fclose($socket); return false; }
    if (!$cmd('AUTH LOGIN', [334])) { fclose($socket); return false; }
    if (!$cmd(base64_encode($cfg['username']), [334])) { fclose($socket); return false; }
    if (!$cmd(base64_encode($cfg['password']), [235])) { fclose($socket); return false; }
    if (!$cmd('MAIL FROM:<' . $cfg['from_email'] . '>', [250])) { fclose($socket); return false; }
    if (!$cmd('RCPT TO:<' . $to . '>', [250,251])) { fclose($socket); return false; }
    if (!$cmd('DATA', [354])) { fclose($socket); return false; }
    $headers = 'From: ' . $cfg['from_name'] . ' <' . $cfg['from_email'] . ">\r\n" . 'To: <' . $to . ">\r\n" . 'Subject: ' . $subject . "\r\n" . 'MIME-Version: 1.0' . "\r\n" . 'Content-Type: text/plain; charset=UTF-8' . "\r\n\r\n";
    $body = str_replace(["\r\n", "\r"], "\n", $body);
    $body = str_replace("\n", "\r\n", $body);
    fwrite($socket, $headers . $body . "\r\n.\r\n");
    $ok = (int)substr($read(), 0, 3) === 250;
    $cmd('QUIT', [221]);
    fclose($socket);
    return $ok;
}
