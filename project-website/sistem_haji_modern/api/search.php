<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) { echo json_encode([]); exit; }
$like = "%$q%";

$result = [];

// Jamaah
$stmt = $pdo->prepare("SELECT id, nama_lengkap, no_pendaftaran FROM jamaah WHERE nama_lengkap LIKE ? OR no_pendaftaran LIKE ? OR nik LIKE ? LIMIT 5");
$stmt->execute([$like, $like, $like]);
$result['jamaah'] = array_map(function($r) {
    return ['title' => $r['nama_lengkap'], 'meta' => $r['no_pendaftaran'], 'url' => BASE_URL . 'jamaah/detail.php?id=' . $r['id']];
}, $stmt->fetchAll());

// Paket
$stmt = $pdo->prepare("SELECT id, nama_paket, kode_paket FROM paket WHERE nama_paket LIKE ? OR kode_paket LIKE ? LIMIT 5");
$stmt->execute([$like, $like]);
$result['paket'] = array_map(function($r) {
    return ['title' => $r['nama_paket'], 'meta' => $r['kode_paket'], 'url' => BASE_URL . 'paket/list.php'];
}, $stmt->fetchAll());

// Invoice
$stmt = $pdo->prepare("SELECT i.id, i.no_invoice, j.nama_lengkap FROM invoice i JOIN jamaah j ON i.jamaah_id=j.id WHERE i.no_invoice LIKE ? OR j.nama_lengkap LIKE ? LIMIT 5");
$stmt->execute([$like, $like]);
$result['invoice'] = array_map(function($r) {
    return ['title' => $r['no_invoice'], 'meta' => $r['nama_lengkap'], 'url' => BASE_URL . 'keuangan/invoice.php'];
}, $stmt->fetchAll());

// Transaksi (pembayaran)
$stmt = $pdo->prepare("SELECT pb.id, pb.no_transaksi, j.nama_lengkap FROM pembayaran pb JOIN jamaah j ON pb.jamaah_id=j.id WHERE pb.no_transaksi LIKE ? OR j.nama_lengkap LIKE ? LIMIT 5");
$stmt->execute([$like, $like]);
$result['transaksi'] = array_map(function($r) {
    return ['title' => $r['no_transaksi'], 'meta' => $r['nama_lengkap'], 'url' => BASE_URL . 'keuangan/pemasukan.php'];
}, $stmt->fetchAll());

echo json_encode($result);
