<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

start_secure_session();

post();
csrf();

$data = json_decode(
    file_get_contents('php://input'),
    true
);

if (!is_array($data)) {
    json_response([
        'ok' => false,
        'message' => 'Data pendaftaran tidak valid.'
    ], 422);
}

/*
 * Ambil data dari form
 */
$name = trim(
    (string) ($data['name'] ?? '')
);

$email = strtolower(
    trim((string) ($data['email'] ?? ''))
);

$phone = normalize_phone(
    (string) ($data['phone'] ?? '')
);

$password = (string) (
    $data['password'] ?? ''
);

/*
 * Validasi nama
 */
if (
    mb_strlen($name) < 2 ||
    mb_strlen($name) > 80
) {
    json_response([
        'ok' => false,
        'message' => 'Nama lengkap tidak valid.'
    ], 422);
}

/*
 * Validasi email
 */
if (
    !filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    ) ||
    mb_strlen($email) > 190
) {
    json_response([
        'ok' => false,
        'message' => 'Email tidak valid.'
    ], 422);
}

/*
 * Validasi nomor WhatsApp
 */
if (!valid_phone($phone)) {
    json_response([
        'ok' => false,
        'message' =>
            'Masukkan nomor WhatsApp Indonesia yang valid.'
    ], 422);
}

/*
 * Password khusus akun RIZZ STORE.
 *
 * Jangan gunakan password Gmail.
 */
if (
    strlen($password) < 8 ||
    strlen($password) > 72
) {
    json_response([
        'ok' => false,
        'message' =>
            'Password RIZZ STORE minimal 8 karakter.'
    ], 422);
}

try {

    $pdo = db();

    /*
     * Cek email atau nomor WhatsApp
     * yang sudah terdaftar.
     */
    $stmt = $pdo->prepare(
        'SELECT
            id,
            email,
            phone
         FROM users
         WHERE email = ?
            OR phone = ?
         LIMIT 1'
    );

    $stmt->execute([
        $email,
        $phone
    ]);

    $existing = $stmt->fetch();

    if ($existing) {

        /*
         * Email sudah digunakan.
         */
        if (
            strtolower(
                (string) $existing['email']
            ) === $email
        ) {

            json_response([
                'ok' => false,
                'message' =>
                    'Email sudah terdaftar.'
            ], 409);
        }

        /*
         * Nomor WhatsApp sudah digunakan.
         */
        json_response([
            'ok' => false,
            'message' =>
                'Nomor WhatsApp sudah terdaftar.'
        ], 409);
    }

    /*
     * Hash password RIZZ STORE.
     */
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    if ($passwordHash === false) {

        json_response([
            'ok' => false,
            'message' =>
                'Password gagal diproses.'
        ], 500);
    }

    /*
     * Buat OTP 6 digit.
     */
    $otp = (string) random_int(
        100000,
        999999
    );

    /*
     * Jangan simpan OTP asli.
     */
    $otpHash = password_hash(
        $otp,
        PASSWORD_DEFAULT
    );

    if ($otpHash === false) {

        json_response([
            'ok' => false,
            'message' =>
                'Kode verifikasi gagal dibuat.'
        ], 500);
    }

    /*
     * OTP berlaku selama 5 menit.
     */
    $expires = date(
        'Y-m-d H:i:s',
        time() + 300
    );

    /*
     * Simpan akun sebagai BELUM TERVERIFIKASI.
     */
    $stmt = $pdo->prepare(
        'INSERT INTO users
        (
            name,
            email,
            phone,
            phone_verified,
            phone_otp_hash,
            phone_otp_expires_at,
            phone_otp_attempts,
            password_hash
        )
        VALUES
        (
            ?,
            ?,
            ?,
            0,
            ?,
            ?,
            0,
            ?
        )'
    );

    $stmt->execute([
        $name,
        $email,
        $phone,
        $otpHash,
        $expires,
        $passwordHash
    ]);

    $userId = (int) $pdo->lastInsertId();

    /*
     * Simpan data sementara ke session.
     *
     * Ini berguna untuk proses verifikasi.
     */
    $_SESSION['pending_verification_user_id'] =
        $userId;

    /*
     * ==================================================
     * PENTING
     * ==================================================
     *
     * Di sini nantinya OTP dikirim melalui
     * WhatsApp Business / WhatsApp Cloud API.
     *
     * Untuk sekarang API WhatsApp belum dipasang,
     * jadi JANGAN mengaku bahwa OTP sudah terkirim.
     *
     * OTP tetap dibuat dan disimpan secara aman
     * dalam database dalam bentuk hash.
     */

    json_response([
        'ok' => true,
        'verification_required' => true,
        'message' =>
            'Akun berhasil dibuat. Nomor WhatsApp harus diverifikasi.'
    ]);

} catch (Throwable $e) {

    /*
     * Jangan tampilkan detail error database
     * kepada pengguna.
     */
    json_response([
        'ok' => false,
        'message' =>
            'Pendaftaran gagal.'
    ], 500);
}