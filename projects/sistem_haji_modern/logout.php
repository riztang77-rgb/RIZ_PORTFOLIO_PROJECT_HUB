<?php
require_once __DIR__ . '/config/config.php';
if (isLoggedIn()) {
    logActivity($pdo, $_SESSION['user_id'], $_SESSION['nama_lengkap'] . ' logout dari sistem');
}
session_destroy();
header('Location: ' . BASE_URL . 'login.php');
exit;
