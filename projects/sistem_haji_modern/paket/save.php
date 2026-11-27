<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: list.php'); exit; }
$id = $_POST['id'] ?? '';
$fields = [
    'kode_paket'=>trim($_POST['kode_paket']), 'nama_paket'=>trim($_POST['nama_paket']), 'jenis'=>$_POST['jenis'],
    'harga'=>str_replace('.','',$_POST['harga']), 'fasilitas'=>trim($_POST['fasilitas']), 'hotel'=>trim($_POST['hotel']),
    'transportasi'=>trim($_POST['transportasi']), 'maskapai'=>trim($_POST['maskapai']),
    'tanggal_keberangkatan'=>$_POST['tanggal_keberangkatan'] ?: null, 'tanggal_kepulangan'=>$_POST['tanggal_kepulangan'] ?: null,
    'kuota'=>$_POST['kuota'], 'status'=>$_POST['status']
];
if ($id) {
    $sql = "UPDATE paket SET " . implode(' = ?, ', array_keys($fields)) . " = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([...array_values($fields), $id]);
    $msg = 'Paket berhasil diperbarui.';
} else {
    $columns = implode(', ', array_keys($fields));
    $placeholders = implode(', ', array_fill(0, count($fields), '?'));
    $pdo->prepare("INSERT INTO paket ($columns) VALUES ($placeholders)")->execute(array_values($fields));
    $msg = 'Paket baru berhasil ditambahkan.';
}
logActivity($pdo, currentUser()['id'], 'Menyimpan data paket: ' . $fields['nama_paket']);
header('Location: list.php?success=' . urlencode($msg));
exit;
