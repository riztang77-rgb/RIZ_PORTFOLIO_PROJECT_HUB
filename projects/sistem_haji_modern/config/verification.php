<?php

require_once __DIR__ . '/../config/config.php';

requireLogin();

header('Content-Type: application/json; charset=utf-8');

$cfg = require __DIR__ . '/../config/verification.php';

$action   = $_POST['action'] ?? '';
$jamaahId = (int)($_POST['jamaah_id'] ?? 0);
$type     = $_POST['type'] ?? '';

function jsonOut(bool $ok, string $message, array $extra = []): void
{
    echo json_encode(
        array_merge(
            [
                'ok' => $ok,
                'message' => $message
            ],
            $extra
        )
    );
    exit;
}

if ($jamaahId <= 0 || !in_array($type, ['email', 'phone'], true)) {
    jsonOut(false, 'Data verifikasi tidak valid.');
}

/*
|--------------------------------------------------------------------------
| Ambil data jamaah
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare(
    'SELECT
        id,
        nama_lengkap,
        email,
        no_hp,
        email_verified_at,
        phone_verified_at
     FROM jamaah
     WHERE id = ?'
);

$stmt->execute([$jamaahId]);

$j = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$j) {
    jsonOut(false, 'Data jamaah tidak ditemukan.');
}

/*
|--------------------------------------------------------------------------
| Ambil tujuan verifikasi
|--------------------------------------------------------------------------
*/
$column = $type === 'email' ? 'email' : 'no_hp';

$value = trim((string)$j[$column]);

if ($value === '') {
    jsonOut(
        false,
        $type === 'email'
            ? 'Gmail wajib diisi.'
            : 'Nomor WhatsApp wajib diisi.'
    );
}

/*
|--------------------------------------------------------------------------
| Validasi Gmail
|--------------------------------------------------------------------------
*/
if ($type === 'email') {

    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        jsonOut(false, 'Format email tidak valid.');
    }

    if (!preg_match('/@gmail\.com$/i', $value)) {
        jsonOut(
            false,
            'Untuk verifikasi ini gunakan alamat Gmail (@gmail.com).'
        );
    }
}

/*
|--------------------------------------------------------------------------
| Normalisasi nomor WhatsApp
|--------------------------------------------------------------------------
*/
if ($type === 'phone') {

    $digits = preg_replace('/\D+/', '', $value);

    if (str_starts_with($digits, '0')) {
        $digits = '62' . substr($digits, 1);
    } elseif (str_starts_with($digits, '8')) {
        $digits = '62' . $digits;
    }

    if (!preg_match('/^62\d{8,15}$/', $digits)) {
        jsonOut(
            false,
            'Nomor WhatsApp tidak valid. Contoh: 081234567890.'
        );
    }

    $value = $digits;
}

/*
|--------------------------------------------------------------------------
| Cek apakah sudah terverifikasi
|--------------------------------------------------------------------------
*/
$verifiedAt = $type === 'email'
    ? $j['email_verified_at']
    : $j['phone_verified_at'];

if ($verifiedAt) {
    jsonOut(
        true,
        ucfirst($type) . ' sudah terverifikasi.',
        [
            'verified' => true
        ]
    );
}

/*
|--------------------------------------------------------------------------
| Cek OTP sebelumnya
|--------------------------------------------------------------------------
*/
$check = $pdo->prepare(
    'SELECT *
     FROM verification_codes
     WHERE jamaah_id = ?
       AND type = ?
       AND used_at IS NULL
     ORDER BY id DESC
     LIMIT 1'
);

$check->execute([$jamaahId, $type]);

$existing = $check->fetch(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| KIRIM OTP
|--------------------------------------------------------------------------
*/
if ($action === 'send') {

    /*
     * Cooldown pengiriman OTP
     */
    if (
        $existing &&
        strtotime($existing['created_at']) +
        (int)$cfg['resend_cooldown_seconds'] > time()
    ) {

        $wait =
            (
                strtotime($existing['created_at']) +
                (int)$cfg['resend_cooldown_seconds']
            ) - time();

        jsonOut(
            false,
            "Tunggu {$wait} detik sebelum meminta OTP baru."
        );
    }

    /*
     * Generate OTP 6 digit
     */
    try {
        $otp = (string) random_int(100000, 999999);
    } catch (Throwable $e) {
        jsonOut(false, 'Gagal membuat kode OTP.');
    }

    $hash = password_hash($otp, PASSWORD_DEFAULT);

    $expires = date(
        'Y-m-d H:i:s',
        time() + ((int)$cfg['otp_expire_minutes'] * 60)
    );

    $message =
        "Kode verifikasi Haji Modern untuk {$j['nama_lengkap']}: {$otp}. "
        . "Kode berlaku {$cfg['otp_expire_minutes']} menit. "
        . "Jangan berikan kode ini kepada siapa pun.";

    /*
     * ---------------------------------------------------------------
     * Gmail
     * ---------------------------------------------------------------
     */
    if ($type === 'email') {

        if (empty($cfg['mail']['enabled'])) {
            jsonOut(
                false,
                'Pengiriman Gmail belum diaktifkan.'
            );
        }

        $sent = sendSmtpMail(
            $cfg['mail'],
            $value,
            'Kode Verifikasi Haji Modern',
            $message
        );

        if (!$sent) {
            jsonOut(
                false,
                'Kode tidak terkirim ke Gmail. '
                . 'Cek username Gmail, App Password, SMTP, '
                . 'dan dukungan TLS/OpenSSL PHP.'
            );
        }
    }

    /*
     * ---------------------------------------------------------------
     * WhatsApp
     * ---------------------------------------------------------------
     */
    else {

        if (empty($cfg['whatsapp']['enabled'])) {
            jsonOut(
                false,
                'Pengiriman WhatsApp belum diaktifkan.'
            );
        }

        $result = sendWhatsApp(
            $cfg['whatsapp'],
            $value,
            $message
        );

        if (!$result['ok']) {

            $providerMessage = $result['message'] ?? '';

            if ($providerMessage !== '') {
                jsonOut(
                    false,
                    'Kode tidak terkirim ke WhatsApp: '
                    . $providerMessage
                );
            }

            jsonOut(
                false,
                'Kode tidak terkirim ke WhatsApp. '
                . 'Cek token provider WhatsApp API dan nomor tujuan.'
            );
        }
    }

    /*
     * Provider sudah menyatakan berhasil.
     * Baru sekarang OTP lama dinonaktifkan dan OTP baru disimpan.
     */
    $pdo->prepare(
        'UPDATE verification_codes
         SET used_at = NOW()
         WHERE jamaah_id = ?
           AND type = ?
           AND used_at IS NULL'
    )->execute([
        $jamaahId,
        $type
    ]);

    $stmt = $pdo->prepare(
        'INSERT INTO verification_codes
        (
            jamaah_id,
            type,
            destination,
            code_hash,
            expires_at,
            created_at
        )
        VALUES (?, ?, ?, ?, ?, NOW())'
    );

    $stmt->execute([
        $jamaahId,
        $type,
        $value,
        $hash,
        $expires
    ]);

    jsonOut(
        true,
        'Kode verifikasi berhasil dikirim. Cek '
        . ($type === 'email' ? 'Gmail' : 'WhatsApp')
        . ' Anda.',
        [
            'expires_in' =>
                (int)$cfg['otp_expire_minutes'] * 60
        ]
    );
}

/*
|--------------------------------------------------------------------------
| VERIFIKASI OTP
|--------------------------------------------------------------------------
*/
if ($action === 'verify') {

    $otp = trim($_POST['otp'] ?? '');

    if (!preg_match('/^\d{6}$/', $otp)) {
        jsonOut(false, 'Masukkan OTP 6 digit.');
    }

    if (!$existing) {
        jsonOut(
            false,
            'OTP tidak ditemukan. Silakan minta OTP baru.'
        );
    }

    if (strtotime($existing['expires_at']) < time()) {
        jsonOut(
            false,
            'OTP sudah kedaluwarsa. Silakan minta OTP baru.'
        );
    }

    if (!password_verify($otp, $existing['code_hash'])) {
        jsonOut(false, 'OTP salah.');
    }

    /*
     * Tentukan kolom verifikasi
     */
    $updateColumn = $type === 'email'
        ? 'email_verified_at'
        : 'phone_verified_at';

    $pdo->beginTransaction();

    try {

        $pdo->prepare(
            "UPDATE jamaah
             SET {$updateColumn} = NOW()
             WHERE id = ?"
        )->execute([
            $jamaahId
        ]);

        $pdo->prepare(
            'UPDATE verification_codes
             SET used_at = NOW()
             WHERE id = ?'
        )->execute([
            $existing['id']
        ]);

        $pdo->commit();

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        jsonOut(
            false,
            'Verifikasi gagal disimpan.'
        );
    }

    jsonOut(
        true,
        ucfirst($type) . ' berhasil diverifikasi.',
        [
            'verified' => true
        ]
    );
}

/*
|--------------------------------------------------------------------------
| Aksi tidak dikenal
|--------------------------------------------------------------------------
*/
jsonOut(false, 'Aksi tidak dikenal.');


/*
|--------------------------------------------------------------------------
| SEND WHATSAPP
|--------------------------------------------------------------------------
|
| Mengirim OTP menggunakan provider WhatsApp API.
|
*/
function sendWhatsApp(
    array $cfg,
    string $target,
    string $message
): array {

    if (
        empty($cfg['endpoint']) ||
        empty($cfg['token'])
    ) {
        return [
            'ok' => false,
            'message' => 'Endpoint atau token WhatsApp belum diatur.'
        ];
    }

    if (!function_exists('curl_init')) {
        return [
            'ok' => false,
            'message' => 'Ekstensi PHP cURL belum aktif.'
        ];
    }

    $ch = curl_init($cfg['endpoint']);

    if ($ch === false) {
        return [
            'ok' => false,
            'message' => 'Gagal membuat koneksi cURL.'
        ];
    }

    curl_setopt_array($ch, [
        CURLOPT_POST => true,

        CURLOPT_POSTFIELDS => http_build_query([
            'target' => $target,
            'message' => $message
        ]),

        CURLOPT_HTTPHEADER => [
            'Authorization: ' . $cfg['token'],
            'Content-Type: application/x-www-form-urlencoded'
        ],

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_TIMEOUT => 20,

        CURLOPT_CONNECTTIMEOUT => 10,

        CURLOPT_SSL_VERIFYPEER => true,

        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);

    $curlError = curl_error($ch);

    $http = (int)curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    /*
     * PHP 8.5:
     * Jangan menggunakan curl_close().
     * Resource/handle akan dibersihkan otomatis.
     */

    if ($response === false) {

        return [
            'ok' => false,
            'message' => $curlError !== ''
                ? $curlError
                : 'Koneksi ke provider WhatsApp gagal.'
        ];
    }

    if ($http < 200 || $http >= 300) {

        return [
            'ok' => false,
            'message' =>
                "Provider WhatsApp mengembalikan HTTP {$http}."
        ];
    }

    $json = json_decode(
        $response,
        true
    );

    if (!is_array($json)) {

        return [
            'ok' => false,
            'message' =>
                'Respons provider WhatsApp bukan JSON yang valid.'
        ];
    }

    /*
     * Fonnte biasanya mengembalikan status true
     * ketika pengiriman diterima.
     */
    if (($json['status'] ?? false) === true) {

        return [
            'ok' => true,
            'message' => 'Pesan diterima provider.'
        ];
    }

    /*
     * Beberapa respons provider menggunakan detail=success.
     */
    if (
        isset($json['detail']) &&
        strtolower((string)$json['detail']) === 'success'
    ) {

        return [
            'ok' => true,
            'message' => 'Pesan diterima provider.'
        ];
    }

    /*
     * Ambil pesan error dari provider.
     */
    $providerMessage =
        $json['message']
        ?? $json['reason']
        ?? $json['detail']
        ?? '';

    if (is_array($providerMessage)) {
        $providerMessage = json_encode(
            $providerMessage,
            JSON_UNESCAPED_UNICODE
        );
    }

    return [
        'ok' => false,
        'message' => $providerMessage !== ''
            ? (string)$providerMessage
            : 'Provider menolak pengiriman pesan.'
    ];
}


/*
|--------------------------------------------------------------------------
| SEND SMTP MAIL
|--------------------------------------------------------------------------
|
| SMTP Gmail menggunakan STARTTLS pada port 587.
|
*/
function sendSmtpMail(
    array $cfg,
    string $to,
    string $subject,
    string $body
): bool {

    if (
        empty($cfg['host']) ||
        empty($cfg['port']) ||
        empty($cfg['username']) ||
        empty($cfg['password']) ||
        empty($cfg['from_email'])
    ) {
        return false;
    }

    if (!function_exists('stream_socket_client')) {
        return false;
    }

    $socket = @stream_socket_client(
        'tcp://' . $cfg['host'] . ':' . $cfg['port'],
        $errno,
        $errstr,
        15,
        STREAM_CLIENT_CONNECT
    );

    if (!$socket) {
        return false;
    }

    stream_set_timeout(
        $socket,
        15
    );

    /*
     * Baca respons SMTP.
     */
    $read = function () use ($socket): string {

        $data = '';

        while (($line = fgets($socket)) !== false) {

            $data .= $line;

            if (
                isset($line[3]) &&
                $line[3] === ' '
            ) {
                break;
            }
        }

        return $data;
    };

    /*
     * Kirim perintah SMTP.
     */
    $cmd = function (
        string $command,
        array $codes
    ) use ($socket, $read): bool {

        fwrite(
            $socket,
            $command . "\r\n"
        );

        $reply = $read();

        $code = (int)substr(
            $reply,
            0,
            3
        );

        return in_array(
            $code,
            $codes,
            true
        );
    };

    /*
     * Greeting
     */
    $greeting = $read();

    if (
        !in_array(
            (int)substr($greeting, 0, 3),
            [220],
            true
        )
    ) {
        fclose($socket);
        return false;
    }

    /*
     * EHLO
     */
    if (!$cmd('EHLO localhost', [250])) {
        fclose($socket);
        return false;
    }

    /*
     * STARTTLS
     */
    if (!$cmd('STARTTLS', [220])) {
        fclose($socket);
        return false;
    }

    /*
     * Pastikan TLS/OpenSSL tersedia.
     */
    if (!function_exists('stream_socket_enable_crypto')) {
        fclose($socket);
        return false;
    }

    $crypto = @stream_socket_enable_crypto(
        $socket,
        true,
        STREAM_CRYPTO_METHOD_TLS_CLIENT
    );

    if ($crypto !== true) {
        fclose($socket);
        return false;
    }

    /*
     * EHLO ulang setelah TLS.
     */
    if (!$cmd('EHLO localhost', [250])) {
        fclose($socket);
        return false;
    }

    /*
     * AUTH LOGIN
     */
    if (!$cmd('AUTH LOGIN', [334])) {
        fclose($socket);
        return false;
    }

    /*
     * Username Gmail
     */
    if (
        !$cmd(
            base64_encode($cfg['username']),
            [334]
        )
    ) {
        fclose($socket);
        return false;
    }

    /*
     * App Password Gmail
     */
    if (
        !$cmd(
            base64_encode($cfg['password']),
            [235]
        )
    ) {
        fclose($socket);
        return false;
    }

    /*
     * MAIL FROM
     */
    if (
        !$cmd(
            'MAIL FROM:<' . $cfg['from_email'] . '>',
            [250]
        )
    ) {
        fclose($socket);
        return false;
    }

    /*
     * RCPT TO
     */
    if (
        !$cmd(
            'RCPT TO:<' . $to . '>',
            [250, 251]
        )
    ) {
        fclose($socket);
        return false;
    }

    /*
     * DATA
     */
    if (!$cmd('DATA', [354])) {
        fclose($socket);
        return false;
    }

    /*
     * Header email
     */
    $fromName = $cfg['from_name'] ?? 'Haji Modern';

    $headers =
        'From: ' . $fromName .
        ' <' . $cfg['from_email'] . ">\r\n" .

        'To: <' . $to . ">\r\n" .

        'Subject: ' . $subject . "\r\n" .

        'MIME-Version: 1.0' . "\r\n" .

        'Content-Type: text/plain; charset=UTF-8' .
        "\r\n\r\n";

    /*
     * Normalisasi body.
     */
    $body = str_replace(
        ["\r\n", "\r"],
        "\n",
        $body
    );

    $body = str_replace(
        "\n",
        "\r\n",
        $body
    );

    /*
     * Kirim email.
     */
    fwrite(
        $socket,
        $headers .
        $body .
        "\r\n.\r\n"
    );

    $reply = $read();

    $ok =
        (int)substr(
            $reply,
            0,
            3
        ) === 250;

    /*
     * Tutup koneksi SMTP.
     * fclose() tetap digunakan karena ini socket PHP.
     */
    @fwrite(
        $socket,
        "QUIT\r\n"
    );

    fclose($socket);

    return $ok;
}