<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
start_secure_session();
require_post();
require_csrf();

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$credential = trim((string)($input['credential'] ?? ''));
if ($credential === '') json_response(['ok'=>false,'message'=>'Credential Google tidak ditemukan.'],400);
if (GOOGLE_CLIENT_ID === 'GANTI_DENGAN_GOOGLE_CLIENT_ID') {
    json_response(['ok'=>false,'message'=>'Google Client ID belum dikonfigurasi di config/config.php.'],500);
}

$url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($credential);
$context = stream_context_create(['http'=>['timeout'=>8,'ignore_errors'=>true]]);
$response = @file_get_contents($url, false, $context);
if ($response === false) json_response(['ok'=>false,'message'=>'Gagal memverifikasi akun Google.'],401);
$claims = json_decode($response, true);
if (!is_array($claims)) json_response(['ok'=>false,'message'=>'Respons verifikasi Google tidak valid.'],401);

$aud = (string)($claims['aud'] ?? '');
$iss = (string)($claims['iss'] ?? '');
$sub = (string)($claims['sub'] ?? '');
$email = filter_var((string)($claims['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$verified = (($claims['email_verified'] ?? 'false') === true || ($claims['email_verified'] ?? '') === 'true');
$exp = (int)($claims['exp'] ?? 0);

if ($aud !== GOOGLE_CLIENT_ID || !in_array($iss, ['accounts.google.com','https://accounts.google.com'], true) || $sub === '' || !$email || !$verified || $exp < time()) {
    json_response(['ok'=>false,'message'=>'Akun Google gagal diverifikasi.'],401);
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO users (google_sub,email,name) VALUES (?,?,?) ON DUPLICATE KEY UPDATE email=VALUES(email), name=VALUES(name), updated_at=CURRENT_TIMESTAMP');
    $stmt->execute([$sub, $email, trim((string)($claims['name'] ?? $email))]);
    $find = $pdo->prepare('SELECT id,name,email FROM users WHERE google_sub=? LIMIT 1');
    $find->execute([$sub]);
    $user = $find->fetch();
    if (!$user) throw new RuntimeException('User gagal disimpan.');

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['login_time'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));

    json_response(['ok'=>true,'message'=>'Berhasil masuk dengan Google.','user'=>['name'=>$user['name'],'email'=>$user['email']],'csrf'=>$_SESSION['csrf']]);
} catch (Throwable $e) {
    json_response(['ok'=>false,'message'=>'Database belum siap. Import database.sql lalu coba lagi.'],500);
}
