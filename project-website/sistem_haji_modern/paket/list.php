<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$list = $pdo->query("SELECT p.*, (SELECT COUNT(*) FROM jamaah j WHERE j.paket_id = p.id) as terisi FROM paket p ORDER BY p.tanggal_keberangkatan ASC")->fetchAll();
$pageTitle = 'Paket Haji';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-heading" style="margin-top:-10px;margin-bottom:18px;">
    <?php if (hasRole('admin')): ?>
    <a href="form.php" class="btn-primary"><i class="fa-solid fa-plus"></i> Tambah Paket</a>
    <?php endif; ?>
</div>

<?php if (isset($_GET['success'])): ?>
<div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;">
    <i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span><?= e($_GET['success']) ?></span>
</div>
<?php endif; ?>

<div class="doc-grid" style="grid-template-columns:repeat(auto-fill,minmax(300px,1fr))">
<?php foreach ($list as $p):
    $persentaseKuota = $p['kuota'] > 0 ? min(100, round($p['terisi'] / $p['kuota'] * 100)) : 0;
?>
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
        <div>
            <span class="badge badge-primary"><?= e($p['jenis']) ?></span>
            <h3 style="margin-top:8px;font-size:16px"><?= e($p['nama_paket']) ?></h3>
            <p style="font-size:11.5px;color:var(--text-400)"><?= e($p['kode_paket']) ?></p>
        </div>
        <?php if (hasRole('admin')): ?>
        <a href="form.php?id=<?= $p['id'] ?>" class="btn-mini"><i class="fa-solid fa-pen"></i></a>
        <?php endif; ?>
    </div>
    <p style="font-size:20px;font-weight:800;color:var(--emerald-700);margin-bottom:10px"><?= rupiah($p['harga']) ?></p>
    <p style="font-size:12.8px;margin-bottom:4px"><i class="fa-solid fa-hotel" style="width:16px;color:var(--text-400)"></i> <?= e($p['hotel']) ?></p>
    <p style="font-size:12.8px;margin-bottom:4px"><i class="fa-solid fa-bus" style="width:16px;color:var(--text-400)"></i> <?= e($p['transportasi']) ?></p>
    <p style="font-size:12.8px;margin-bottom:10px"><i class="fa-solid fa-plane" style="width:16px;color:var(--text-400)"></i> <?= e($p['maskapai']) ?></p>
    <p style="font-size:12.5px;color:var(--text-400);margin-bottom:12px"><?= e($p['fasilitas']) ?></p>

    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
        <span>Kuota Terisi</span><span><b><?= (int)$p['terisi'] ?></b> / <?= (int)$p['kuota'] ?></span>
    </div>
    <div style="background:var(--bg);border-radius:20px;height:8px;overflow:hidden">
        <div style="background:var(--gold-500);height:100%;width:<?= $persentaseKuota ?>%"></div>
    </div>

    <p style="font-size:12.5px;margin-top:12px"><i class="fa-solid fa-calendar" style="color:var(--text-400)"></i> Berangkat: <b><?= tanggalIndo($p['tanggal_keberangkatan']) ?></b></p>
</div>
<?php endforeach; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
