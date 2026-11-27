<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . rtrim(BASE_URL, '/') . '/login.php');
        exit;
    }
}

function currentUser() {
    return [
        'id'   => $_SESSION['user_id'] ?? null,
        'nama' => $_SESSION['nama_lengkap'] ?? '',
        'role' => $_SESSION['role'] ?? '',
    ];
}

function hasRole(...$roles) {
    return in_array($_SESSION['role'] ?? '', $roles, true);
}

function requireRole(...$roles) {
    if (!hasRole(...$roles)) {
        die('<div style="padding:40px;font-family:sans-serif">Akses ditolak. Anda tidak memiliki izin untuk halaman ini.</div>');
    }
}
