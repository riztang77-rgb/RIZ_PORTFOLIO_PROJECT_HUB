<?php

declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'rizz_store';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = new PDO(
        'mysql:host=' . DB_HOST .
        ';port=' . DB_PORT .
        ';dbname=' . DB_NAME .
        ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $pdo;
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 2592000,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    ini_set('session.gc_maxlifetime', '2592000');
    session_start();

    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);

    header(
        'Content-Type: application/json; charset=utf-8'
    );

    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    exit;
}

function post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response([
            'ok' => false,
            'message' => 'Method tidak diizinkan.'
        ], 405);
    }
}

function csrf(): void
{
    $sessionToken = $_SESSION['csrf'] ?? '';
    $requestToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        !$sessionToken ||
        !$requestToken ||
        !hash_equals($sessionToken, $requestToken)
    ) {
        json_response([
            'ok' => false,
            'message' => 'Token keamanan tidak valid.'
        ], 403);
    }
}

function auth(): int
{
    if (empty($_SESSION['user_id'])) {
        json_response([
            'ok' => false,
            'message' => 'Silakan login terlebih dahulu.'
        ], 401);
    }

    return (int) $_SESSION['user_id'];
}

function normalize_phone(string $phone): string
{
    $phone = trim($phone);

    $phone = preg_replace('/[^\d+]/', '', $phone);

    if (str_starts_with($phone, '+62')) {
        $phone = '0' . substr($phone, 3);
    }

    if (str_starts_with($phone, '62')) {
        $phone = '0' . substr($phone, 2);
    }

    return $phone;
}

function valid_phone(string $phone): bool
{
    return (bool) preg_match(
        '/^08[1-9][0-9]{8,13}$/',
        $phone
    );
}