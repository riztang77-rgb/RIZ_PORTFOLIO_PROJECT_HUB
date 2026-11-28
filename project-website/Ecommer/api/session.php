<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

start_secure_session();

if (empty($_SESSION['user_id'])) {
    json_response([
        'ok' => true,
        'csrf' => $_SESSION['csrf'],
        'logged_in' => false,
        'user' => null
    ]);
}

try {
    $pdo = db();

    $stmt = $pdo->prepare(
        'SELECT id, name, email, phone, phone_verified
         FROM users
         WHERE id = ?
         LIMIT 1'
    );

    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION = [];
        json_response([
            'ok' => true,
            'csrf' => $_SESSION['csrf'],
            'logged_in' => false,
            'user' => null
        ]);
    }

    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];

    json_response([
        'ok' => true,
        'csrf' => $_SESSION['csrf'],
        'logged_in' => true,
        'user' => [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'phone_verified' => (int) $user['phone_verified'] === 1
        ]
    ]);

} catch (Throwable $e) {
    json_response([
        'ok' => false,
        'message' => 'Session gagal dimuat.'
    ], 500);
}
