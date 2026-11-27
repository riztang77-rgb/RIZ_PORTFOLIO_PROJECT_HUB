<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin','finance','pimpinan');

$bulan = $_GET['bulan'] ?? date('Y-m');

$pemasukanBulan = $pdo->prepare("SELECT * FROM pembayaran WHERE DATE_FORMAT(tanggal,'%Y-%m') = ? ORDER BY tanggal");
$pemasukanBulan->execute([$bulan]);
$pemasukanList = $pemasukanBulan->fetchAll();
$totalPemasukanBulan = array_sum(array_column($pemasukanList, 'jumlah'));

$pengeluaranBulan = $pdo->prepare("SELECT * FROM pengeluaran WHERE DATE_FORMAT(tanggal,'%Y-%m') = ? ORDER BY tanggal");
$pengeluaranBulan->execute([$bulan]);
$pengeluaranList = $pengeluaranBulan->fetchAll();
$totalPengeluaranBulan = array_sum(array_column($pengeluaranList, 'jumlah'));

// Laporan per paket
$perPaket = $pdo->query("
    SELECT p.nama_paket, COUNT(j.id) jumlah_jamaah,
           COALESCE(SUM(pb.jumlah),0) total_masuk, COALESCE(SUM(p.harga * (j.id IS NOT NULL)),0) total_tagihan
    FROM paket p
    LEFT JOIN jamaah j ON j.paket_id = p.id
    LEFT JOIN pembayaran pb ON pb.jamaah_id = j.id
    GROUP BY p.id
")->fetchAll();

$pageTitle = 'Laporan';
include __DIR__ . '/../includes/header.php';
?>

<div class="filter-bar">
    <form method="GET" style="display:flex;gap:10px;align-items:center">
        <label style="font-size:13px;font-weight:600">Periode:</label>
        <input type="month" name="bulan" value="<?= e($bulan) ?>" onchange="this.form.submit()">
    </form>
    <div style="margin-left:auto;display:flex;gap:8px">
        <a href="export_excel.php?bulan=<?= e($bulan) ?>" class="btn-secondary"><i class="fa-solid fa-file-excel"></i> Export Excel</a>
        <a href="#" onclick="window.print();return false;" class="btn-secondary"><i class="fa-solid fa-file-pdf"></i> Export PDF</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon icon-emerald"><i class="fa-solid fa-arrow-trend-up"></i></div>
        <div class="stat-label">Pemasukan Periode Ini</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($totalPemasukanBulan) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-danger"><i class="fa-solid fa-arrow-trend-down"></i></div>
        <div class="stat-label">Pengeluaran Periode Ini</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($totalPengeluaranBulan) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-gold"><i class="fa-solid fa-scale-balanced"></i></div>
        <div class="stat-label">Selisih (Laba/Rugi)</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($totalPemasukanBulan - $totalPengeluaranBulan) ?></div>
    </div>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">Rincian Pemasukan — <?= date('F Y', strtotime($bulan.'-01')) ?></div>
        <div class="table-wrap" style="box-shadow:none">
        <table><thead><tr><th>Tanggal</th><th>No. Transaksi</th><th>Jumlah</th></tr></thead>
        <tbody>
        <?php if(empty($pemasukanList)): ?><tr><td colspan="3"><div class="empty-state"><i class="fa-solid fa-inbox"></i>Tidak ada data.</div></td></tr>
        <?php else: foreach($pemasukanList as $p): ?>
        <tr><td><?= tanggalIndo($p['tanggal']) ?></td><td><?= e($p['no_transaksi']) ?></td><td><?= rupiah($p['jumlah']) ?></td></tr>
        <?php endforeach; endif; ?>
        </tbody></table>
        </div>
    </div>
    <div class="panel">
        <div class="panel-title">Rincian Pengeluaran — <?= date('F Y', strtotime($bulan.'-01')) ?></div>
        <div class="table-wrap" style="box-shadow:none">
        <table><thead><tr><th>Tanggal</th><th>Kategori</th><th>Jumlah</th></tr></thead>
        <tbody>
        <?php if(empty($pengeluaranList)): ?><tr><td colspan="3"><div class="empty-state"><i class="fa-solid fa-inbox"></i>Tidak ada data.</div></td></tr>
        <?php else: foreach($pengeluaranList as $p): ?>
        <tr><td><?= tanggalIndo($p['tanggal']) ?></td><td><?= e($p['kategori']) ?></td><td><?= rupiah($p['jumlah']) ?></td></tr>
        <?php endforeach; endif; ?>
        </tbody></table>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title">Laporan Per Paket</div>
    <div class="table-wrap" style="box-shadow:none">
    <table>
    <thead><tr><th>Paket</th><th>Jumlah Jamaah</th><th>Total Masuk</th></tr></thead>
    <tbody>
    <?php foreach ($perPaket as $pp): ?>
    <tr><td><?= e($pp['nama_paket']) ?></td><td><?= (int)$pp['jumlah_jamaah'] ?></td><td><?= rupiah($pp['total_masuk']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
    </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
