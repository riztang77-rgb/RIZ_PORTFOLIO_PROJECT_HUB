<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT i.*, j.nama_lengkap, j.no_pendaftaran, j.alamat, j.no_hp FROM invoice i JOIN jamaah j ON i.jamaah_id = j.id WHERE i.id = ?");
$stmt->execute([$id]);
$inv = $stmt->fetch();
if (!$inv) { die('Invoice tidak ditemukan.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice <?= e($inv['no_invoice']) ?></title>
<style>
body{font-family:Arial,sans-serif;color:#0e1b16;padding:40px;max-width:750px;margin:0 auto;}
.head{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:3px solid #0a3d2c;padding-bottom:20px;margin-bottom:24px;}
.head h1{color:#0a3d2c;font-size:22px;margin-bottom:4px;}
.head p{font-size:12px;color:#666;}
.inv-title{text-align:right;}
.inv-title h2{font-size:26px;color:#d4af37;letter-spacing:1px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;text-align:left;border-bottom:1px solid #ddd;font-size:13px;}
th{background:#f4f7f5;}
.total-row td{font-weight:bold;font-size:15px;border-top:2px solid #0a3d2c;}
.info-grid{display:flex;justify-content:space-between;margin-bottom:10px;}
.btn-print{margin-top:30px;padding:10px 20px;background:#0a3d2c;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:13px;}
@media print{.btn-print{display:none;}}
</style>
</head>
<body>
<div class="head">
    <div>
        <h1>Sistem Haji Modern</h1>
        <p>Jl. Contoh Alamat Kantor No. 123, Surakarta<br>Telp: (0271) 000000 | Email: info@hajimodern.co.id</p>
    </div>
    <div class="inv-title">
        <h2>INVOICE</h2>
        <p><b><?= e($inv['no_invoice']) ?></b></p>
    </div>
</div>

<div class="info-grid">
    <div>
        <p><b>Ditagihkan kepada:</b></p>
        <p><?= e($inv['nama_lengkap']) ?></p>
        <p><?= e($inv['no_pendaftaran']) ?></p>
        <p><?= e($inv['alamat']) ?></p>
        <p><?= e($inv['no_hp']) ?></p>
    </div>
    <div style="text-align:right">
        <p><b>Tanggal Invoice:</b> <?= tanggalIndo($inv['tanggal']) ?></p>
        <p><b>Jatuh Tempo:</b> <?= tanggalIndo($inv['jatuh_tempo']) ?></p>
        <p><b>Status:</b> <?= ucfirst(str_replace('_',' ',$inv['status'])) ?></p>
    </div>
</div>

<table>
<thead><tr><th>Deskripsi</th><th style="text-align:right">Jumlah</th></tr></thead>
<tbody>
<tr><td><?= e($inv['keterangan'] ?: 'Tagihan Paket Haji') ?></td><td style="text-align:right"><?= rupiah($inv['jumlah_tagihan']) ?></td></tr>
<tr class="total-row"><td>Total Tagihan</td><td style="text-align:right"><?= rupiah($inv['jumlah_tagihan']) ?></td></tr>
</tbody>
</table>

<p style="margin-top:30px;font-size:12px;color:#666">Mohon lakukan pembayaran sebelum tanggal jatuh tempo. Terima kasih.</p>

<button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</body>
</html>
