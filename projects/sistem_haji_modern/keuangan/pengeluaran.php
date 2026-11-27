<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin','finance','pimpinan');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noBukti = generateNomor('EXP', $pdo, 'pengeluaran', 'no_bukti');
    $stmt = $pdo->prepare("INSERT INTO pengeluaran (no_bukti, tanggal, kategori, jumlah, keterangan, dicatat_oleh) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$noBukti, $_POST['tanggal'], $_POST['kategori'], str_replace('.','',$_POST['jumlah']), trim($_POST['keterangan']), currentUser()['id']]);
    logActivity($pdo, currentUser()['id'], "Mencatat pengeluaran $noBukti sebesar " . rupiah($_POST['jumlah']));
    header('Location: pengeluaran.php?success=1');
    exit;
}

$list = $pdo->query("SELECT * FROM pengeluaran ORDER BY tanggal DESC, id DESC LIMIT 50")->fetchAll();
$totalPengeluaran = $pdo->query("SELECT COALESCE(SUM(jumlah),0) t FROM pengeluaran")->fetch()['t'];

$pageTitle = 'Pengeluaran';
include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;">
    <i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span>Pengeluaran berhasil dicatat.</span>
</div>
<?php endif; ?>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">Catat Pengeluaran Baru</div>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option>Operasional</option><option>Hotel</option><option>Transportasi</option>
                        <option>Konsumsi</option><option>Gaji</option><option>Marketing</option><option>Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" required min="0" placeholder="cth: 1000000">
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" placeholder="Opsional">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Pengeluaran</button>
                </div>
            </div>
        </form>
    </div>
    <div class="panel">
        <div class="panel-title">Ringkasan</div>
        <p style="font-size:12.5px;color:var(--text-400)">Total Seluruh Pengeluaran</p>
        <p style="font-size:24px;font-weight:800;color:var(--danger)"><?= rupiah($totalPengeluaran) ?></p>
    </div>
</div>

<div class="table-wrap">
<table>
<thead><tr><th>No. Bukti</th><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Jumlah</th></tr></thead>
<tbody>
<?php if (empty($list)): ?>
<tr><td colspan="5"><div class="empty-state"><i class="fa-solid fa-file-invoice"></i>Belum ada transaksi pengeluaran.</div></td></tr>
<?php else: foreach ($list as $l): ?>
<tr>
    <td><b><?= e($l['no_bukti']) ?></b></td>
    <td><?= tanggalIndo($l['tanggal']) ?></td>
    <td><span class="badge badge-secondary"><?= e($l['kategori']) ?></span></td>
    <td><?= e($l['keterangan']) ?></td>
    <td style="color:var(--danger);font-weight:700"><?= rupiah($l['jumlah']) ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
