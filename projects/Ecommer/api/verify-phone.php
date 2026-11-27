<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

start_secure_session();
post();
csrf();

$data = json_decode(
    file_get_contents('php://input'),
    true
) ?: [];

$userId = (int) ($data['user_id'] ?? 0);
$otp = trim((string) ($data['otp'] ?? ''));

if ($userId < 1 || !preg_match('/^\d{6}$/', $otp)) {
    json_response([
        'ok' => false,
        'message' => 'Kode OTP tidak valid.'
    ], 422);
}

try {
    $pdo = db();

    $stmt = $pdo->prepare(
        'SELECT
            id,
            name,
            email,
            phone,
            phone_verified,
            phone_otp_hash,
            phone_otp_expires_at,
            phone_otp_attempts
         FROM users
         WHERE id = ?
         LIMIT 1'
    );

    $stmt->execute([$userId]);

    $user = $stmt->fetch();

    if (!$user) {
        json_response([
            'ok' => false,
            'message' => 'Akun tidak ditemukan.'
        ], 404);
    }

    if ((int) $user['phone_verified'] === 1) {
        json_response([
            'ok' => false,
            'message' => 'Nomor sudah terverifikasi.'
        ], 409);
    }

    if (
        empty($user['phone_otp_expires_at']) ||
        strtotime($user['phone_otp_expires_at']) < time()
    ) {
        json_response([
            'ok' => false,
            'message' =>
                'Kode OTP sudah kedaluwarsa.'
        ], 422);
    }

    if ((int) $user['phone_otp_attempts'] >= 5) {
        json_response([
            'ok' => false,
            'message' =>
                'Terlalu banyak percobaan OTP.'
        ], 429);
    }

    if (
        empty($user['phone_otp_hash']) ||
        !password_verify(
            $otp,
            $user['phone_otp_hash']
        )
    ) {
        $stmt = $pdo->prepare(
            'UPDATE users
             SET phone_otp_attempts =
                 phone_otp_attempts + 1
             WHERE id = ?'
        );

        $stmt->execute([$userId]);

        json_response([
            'ok' => false,
            'message' => 'Kode OTP salah.'
        ], 422);
    }

    $stmt = $pdo->prepare(
        'UPDATE users
         SET
            phone_verified = 1,
            phone_otp_hash = NULL,
            phone_otp_expires_at = NULL,
            phone_otp_attempts = 0
         WHERE id = ?'
    );

    $stmt->execute([$userId]);

    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['csrf'] = bin2hex(
        random_bytes(32)
    );

    json_response([
        'ok' => true,
        'message' =>
            'Nomor WhatsApp berhasil diverifikasi.',
        'csrf' => $_SESSION['csrf'],
        'user' => [
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'phone_verified' => true
        ]
    ]);
} catch (Throwable $e) {
    json_response([
        'ok' => false,
        'message' => 'Verifikasi gagal.'
    ], 500);
}