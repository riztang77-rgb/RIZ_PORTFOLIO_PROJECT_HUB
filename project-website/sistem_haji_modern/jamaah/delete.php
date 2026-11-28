<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin');

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("SELECT nama_lengkap FROM jamaah WHERE id = ?");
    $stmt->execute([$id]);
    $j = $stmt->fetch();
    $pdo->prepare("DELETE FROM jamaah WHERE id = ?")->execute([$id]);
    if ($j) logActivity($pdo, currentUser()['id'], 'Menghapus data jamaah: ' . $j['nama_lengkap']);
}
header('Location: list.php?success=' . urlencode('Data jamaah berhasil dihapus.'));
exit;
