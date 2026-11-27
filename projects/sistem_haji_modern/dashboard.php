<?php
require_once __DIR__ . '/config/config.php';
requireLogin();

// ---- Statistik utama ----
$totalJamaah = $pdo->query("SELECT COUNT(*) c FROM jamaah")->fetch()['c'];
$totalPembayaran = $pdo->query("SELECT COALESCE(SUM(jumlah),0) t FROM pembayaran")->fetch()['t'];
$totalPengeluaranAll = $pdo->query("SELECT COALESCE(SUM(jumlah),0) t FROM pengeluaran")->fetch()['t'];

// Piutang = total harga paket seluruh jamaah - total sudah dibayar
$totalTagihan = $pdo->query("SELECT COALESCE(SUM(p.harga),0) t FROM jamaah j JOIN paket p ON j.paket_id = p.id")->fetch()['t'];
$totalPiutang = max(0, $totalTagihan - $totalPembayaran);

$pendapatanBulanIni = $pdo->query("SELECT COALESCE(SUM(jumlah),0) t FROM pembayaran WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetch()['t'];
$pengeluaranBulanIni = $pdo->query("SELECT COALESCE(SUM(jumlah),0) t FROM pengeluaran WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetch()['t'];
$saldo = $totalPembayaran - $totalPengeluaranAll;

// ---- Grafik keuangan 6 bulan terakhir ----
$bulanLabels = []; $pemasukanData = []; $pengeluaranData = [];
for ($i = 5; $i >= 0; $i--) {
    $ym = date('Y-m', strtotime("-$i month"));
    $bulanLabels[] = date('M Y', strtotime("-$i month"));
    $stmtP = $pdo->prepare("SELECT COALESCE(SUM(jumlah),0) t FROM pembayaran WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?");
    $stmtP->execute([$ym]);
    $pemasukanData[] = (float)$stmtP->fetch()['t'];
    $stmtE = $pdo->prepare("SELECT COALESCE(SUM(jumlah),0) t FROM pengeluaran WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?");
    $stmtE->execute([$ym]);
    $pengeluaranData[] = (float)$stmtE->fetch()['t'];
}

// ---- Grafik jumlah jamaah per paket ----
$jamaahPerPaket = $pdo->query("SELECT p.nama_paket, COUNT(j.id) jumlah FROM paket p LEFT JOIN jamaah j ON j.paket_id = p.id GROUP BY p.id ORDER BY jumlah DESC")->fetchAll();
$paketLabels = array_column($jamaahPerPaket, 'nama_paket');
$paketValues = array_map('intval', array_column($jamaahPerPaket, 'jumlah'));

// ---- Aktivitas terbaru ----
$aktivitas = $pdo->query("SELECT a.*, u.nama_lengkap FROM activity_log a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT 8")->fetchAll();

// ---- Countdown keberangkatan ----
$countdowns = $pdo->query("SELECT nama_paket, tanggal_keberangkatan, DATEDIFF(tanggal_keberangkatan, CURDATE()) sisa FROM paket WHERE tanggal_keberangkatan >= CURDATE() ORDER BY tanggal_keberangkatan ASC LIMIT 3")->fetchAll();

$pageTitle = 'Dashboard Executive';
include __DIR__ . '/includes/header.php';
?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon icon-emerald"><i class="fa-solid fa-users"></i></div>
        <div class="stat-label">Total Jamaah</div>
        <div class="stat-value"><?= number_format($totalJamaah) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-gold"><i class="fa-solid fa-hand-holding-dollar"></i></div>
        <div class="stat-label">Total Pembayaran</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($totalPembayaran) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-danger"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        <div class="stat-label">Total Piutang</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($totalPiutang) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-info"><i class="fa-solid fa-wallet"></i></div>
        <div class="stat-label">Saldo Kas</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($saldo) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-emerald"><i class="fa-solid fa-arrow-trend-up"></i></div>
        <div class="stat-label">Pendapatan Bulan Ini</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($pendapatanBulanIni) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-danger"><i class="fa-solid fa-arrow-trend-down"></i></div>
        <div class="stat-label">Pengeluaran Bulan Ini</div>
        <div class="stat-value" style="font-size:18px"><?= rupiah($pengeluaranBulanIni) ?></div>
    </div>
</div>

<?php if (!empty($countdowns)): ?>
<div class="panel" style="margin-bottom:22px">
    <div class="panel-title">Countdown Keberangkatan</div>
    <div class="countdown-row">
        <?php foreach ($countdowns as $c): ?>
        <div class="countdown-card">
            <div class="cc-days"><?= (int)$c['sisa'] ?> Hari</div>
            <div class="cc-label">menuju keberangkatan</div>
            <div class="cc-name"><i class="fa-solid fa-plane-departure"></i> <?= e($c['nama_paket']) ?> — <?= tanggalIndo($c['tanggal_keberangkatan']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">Grafik Keuangan <small>6 bulan terakhir</small></div>
        <canvas id="chartKeuangan" height="110"></canvas>
    </div>
    <div class="panel">
        <div class="panel-title">Aktivitas Terbaru</div>
        <div class="activity-list">
            <?php if (empty($aktivitas)): ?>
                <div class="empty-state"><i class="fa-solid fa-clock-rotate-left"></i>Belum ada aktivitas.</div>
            <?php else: foreach ($aktivitas as $a): ?>
            <div class="activity-item">
                <div class="activity-dot"></div>
                <div>
                    <div class="activity-text"><b><?= e($a['nama_lengkap'] ?? 'Sistem') ?></b> — <?= e($a['aktivitas']) ?></div>
                    <div class="activity-time"><?= tanggalIndo($a['created_at'], true) ?></div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title">Jumlah Jamaah per Paket</div>
    <canvas id="chartJamaah" height="90"></canvas>
</div>

<script>
renderKeuanganChart('chartKeuangan', <?= json_encode($bulanLabels) ?>, <?= json_encode($pemasukanData) ?>, <?= json_encode($pengeluaranData) ?>);
renderJamaahChart('chartJamaah', <?= json_encode($paketLabels) ?>, <?= json_encode($paketValues) ?>);
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
