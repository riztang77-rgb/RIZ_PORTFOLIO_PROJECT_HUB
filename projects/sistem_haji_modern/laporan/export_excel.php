<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin','finance','pimpinan');

$bulan = $_GET['bulan'] ?? date('Y-m');

$pemasukan = $pdo->prepare("SELECT tanggal, no_transaksi, jenis_pembayaran, metode, jumlah FROM pembayaran WHERE DATE_FORMAT(tanggal,'%Y-%m') = ? ORDER BY tanggal");
$pemasukan->execute([$bulan]);
$pemasukanList = $pemasukan->fetchAll();

$pengeluaran = $pdo->prepare("SELECT tanggal, no_bukti, kategori, keterangan, jumlah FROM pengeluaran WHERE DATE_FORMAT(tanggal,'%Y-%m') = ? ORDER BY tanggal");
$pengeluaran->execute([$bulan]);
$pengeluaranList = $pengeluaran->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan-keuangan-' . $bulan . '.csv');

$out = fopen('php://output', 'w');
fputs($out, "\xEF\xBB\xBF"); // BOM agar Excel baca UTF-8 dengan benar

fputcsv($out, ['LAPORAN KEUANGAN - ' . date('F Y', strtotime($bulan.'-01'))]);
fputcsv($out, []);
fputcsv($out, ['PEMASUKAN']);
fputcsv($out, ['Tanggal', 'No. Transaksi', 'Jenis', 'Metode', 'Jumlah']);
$totalMasuk = 0;
foreach ($pemasukanList as $p) {
    fputcsv($out, [$p['tanggal'], $p['no_transaksi'], $p['jenis_pembayaran'], $p['metode'], $p['jumlah']]);
    $totalMasuk += $p['jumlah'];
}
fputcsv($out, ['', '', '', 'Total Pemasukan', $totalMasuk]);
fputcsv($out, []);
fputcsv($out, ['PENGELUARAN']);
fputcsv($out, ['Tanggal', 'No. Bukti', 'Kategori', 'Keterangan', 'Jumlah']);
$totalKeluar = 0;
foreach ($pengeluaranList as $p) {
    fputcsv($out, [$p['tanggal'], $p['no_bukti'], $p['kategori'], $p['keterangan'], $p['jumlah']]);
    $totalKeluar += $p['jumlah'];
}
fputcsv($out, ['', '', '', 'Total Pengeluaran', $totalKeluar]);
fputcsv($out, []);
fputcsv($out, ['', '', '', 'SELISIH (LABA/RUGI)', $totalMasuk - $totalKeluar]);
fclose($out);
exit;
