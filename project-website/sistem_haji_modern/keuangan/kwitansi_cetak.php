<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT i.*, j.nama_lengkap, j.no_pendaftaran FROM invoice i JOIN jamaah j ON i.jamaah_id = j.id WHERE i.id = ?");
$stmt->execute([$id]);
$inv = $stmt->fetch();
if (!$inv) { die('Data tidak ditemukan.'); }

function terbilang($angka) {
    $angka = (int)$angka;
    $huruf = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
    if ($angka < 12) return $huruf[$angka];
    if ($angka < 20) return terbilang($angka - 10) . ' Belas';
    if ($angka < 100) return trim(terbilang(intdiv($angka,10)) . ' Puluh ' . terbilang($angka % 10));
    if ($angka < 200) return 'Seratus ' . trim(terbilang($angka - 100));
    if ($angka < 1000) return trim(terbilang(intdiv($angka,100)) . ' Ratus ' . terbilang($angka % 100));
    if ($angka < 2000) return 'Seribu ' . trim(terbilang($angka - 1000));
    if ($angka < 1000000) return trim(terbilang(intdiv($angka,1000)) . ' Ribu ' . terbilang($angka % 1000));
    if ($angka < 1000000000) return trim(terbilang(intdiv($angka,1000000)) . ' Juta ' . terbilang($angka % 1000000));
    return trim(terbilang(intdiv($angka,1000000000)) . ' Miliar ' . terbilang($angka % 1000000000));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kwitansi <?= e($inv['no_invoice']) ?></title>
<style>
body{font-family:Arial,sans-serif;color:#0e1b16;padding:40px;}
.kwitansi{max-width:700px;margin:0 auto;border:2px solid #0a3d2c;border-radius:10px;padding:30px;}
.kwitansi-head{text-align:center;border-bottom:2px dashed #0a3d2c;padding-bottom:16px;margin-bottom:20px;}
.kwitansi-head h1{color:#0a3d2c;font-size:20px;}
.row{display:flex;margin-bottom:14px;font-size:13.5px;}
.row .label{width:180px;color:#555;}
.row .value{flex:1;font-weight:bold;border-bottom:1px dotted #999;padding-bottom:4px;}
.jumlah-box{background:#f4f7f5;border-radius:8px;padding:16px;text-align:center;margin:20px 0;}
.jumlah-box .angka{font-size:24px;font-weight:800;color:#0a3d2c;}
.ttd{display:flex;justify-content:flex-end;margin-top:50px;text-align:center;}
.ttd div{width:200px;}
.btn-print{margin-top:24px;padding:10px 20px;background:#0a3d2c;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:13px;}
@media print{.btn-print{display:none;}}
</style>
</head>
<body>
<div class="kwitansi">
    <div class="kwitansi-head">
        <h1>KWITANSI PEMBAYARAN</h1>
        <p style="font-size:12px;color:#666">Sistem Haji Modern — No: <?= e($inv['no_invoice']) ?></p>
    </div>

    <div class="row"><div class="label">Sudah terima dari</div><div class="value"><?= e($inv['nama_lengkap']) ?> (<?= e($inv['no_pendaftaran']) ?>)</div></div>
    <div class="row"><div class="label">Untuk pembayaran</div><div class="value"><?= e($inv['keterangan'] ?: 'Pembayaran Paket Haji') ?></div></div>
    <div class="row"><div class="label">Tanggal</div><div class="value"><?= tanggalIndo($inv['tanggal']) ?></div></div>

    <div class="jumlah-box">
        <p style="font-size:11px;color:#666">JUMLAH</p>
        <p class="angka"><?= rupiah($inv['jumlah_tagihan']) ?></p>
        <p style="font-size:12px;font-style:italic">"<?= terbilang($inv['jumlah_tagihan']) ?> Rupiah"</p>
    </div>

    <div class="ttd">
        <div>
            <p>Surakarta, <?= tanggalIndo(date('Y-m-d')) ?></p>
            <br><br><br>
            <p style="border-top:1px solid #333;padding-top:4px">Penerima</p>
        </div>
    </div>
</div>
<div style="text-align:center"><button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button></div>
</body>
</html>
