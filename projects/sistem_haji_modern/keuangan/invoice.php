<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin','finance','pimpinan');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noInvoice = generateNomor('INV', $pdo, 'invoice', 'no_invoice');
    $stmt = $pdo->prepare("INSERT INTO invoice (no_invoice, jamaah_id, tanggal, jumlah_tagihan, jatuh_tempo, status, keterangan) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$noInvoice, $_POST['jamaah_id'], $_POST['tanggal'], str_replace('.','',$_POST['jumlah_tagihan']), $_POST['jatuh_tempo'] ?: null, 'belum_dibayar', trim($_POST['keterangan'])]);
    logActivity($pdo, currentUser()['id'], "Membuat invoice $noInvoice");
    header('Location: invoice.php?success=1');
    exit;
}

$jamaahOptions = $pdo->query("SELECT j.id, j.nama_lengkap, j.no_pendaftaran, p.harga FROM jamaah j LEFT JOIN paket p ON j.paket_id = p.id ORDER BY j.nama_lengkap")->fetchAll();
$list = $pdo->query("SELECT i.*, j.nama_lengkap FROM invoice i JOIN jamaah j ON i.jamaah_id = j.id ORDER BY i.tanggal DESC, i.id DESC")->fetchAll();

$pageTitle = 'Invoice & Kwitansi';
include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;">
    <i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span>Invoice berhasil dibuat.</span>
</div>
<?php endif; ?>

<div class="panel" style="margin-bottom:22px">
    <div class="panel-title">Buat Invoice Baru</div>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group full">
                <label>Jamaah</label>
                <select name="jamaah_id" id="jamaahSelect" required>
                    <option value="">— Pilih Jamaah —</option>
                    <?php foreach ($jamaahOptions as $j): ?>
                    <option value="<?= $j['id'] ?>" data-harga="<?= (float)$j['harga'] ?>"><?= e($j['nama_lengkap']) ?> (<?= e($j['no_pendaftaran']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Invoice</label>
                <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label>Jatuh Tempo</label>
                <input type="date" name="jatuh_tempo">
            </div>
            <div class="form-group">
                <label>Jumlah Tagihan (Rp)</label>
                <input type="number" name="jumlah_tagihan" id="jumlahTagihan" required min="0">
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Opsional">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fa-solid fa-file-invoice"></i> Buat Invoice</button>
            </div>
        </div>
    </form>
</div>

<div class="table-wrap">
<table>
<thead><tr><th>No. Invoice</th><th>Jamaah</th><th>Tanggal</th><th>Jatuh Tempo</th><th>Jumlah</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead>
<tbody>
<?php if (empty($list)): ?>
<tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-file-invoice"></i>Belum ada invoice dibuat.</div></td></tr>
<?php else: foreach ($list as $l): ?>
<tr>
    <td><b><?= e($l['no_invoice']) ?></b></td>
    <td><?= e($l['nama_lengkap']) ?></td>
    <td><?= tanggalIndo($l['tanggal']) ?></td>
    <td><?= tanggalIndo($l['jatuh_tempo']) ?></td>
    <td><?= rupiah($l['jumlah_tagihan']) ?></td>
    <td><?php
        $map = ['belum_dibayar'=>['Belum Dibayar','danger'],'sebagian'=>['Sebagian','warning'],'lunas'=>['Lunas','success']];
        [$lbl,$col] = $map[$l['status']] ?? [$l['status'],'secondary'];
        echo "<span class=\"badge badge-$col\">$lbl</span>";
    ?></td>
    <td>
        <div class="table-actions" style="justify-content:flex-end">
            <a href="invoice_cetak.php?id=<?= $l['id'] ?>" target="_blank" class="btn-mini" title="Cetak Invoice"><i class="fa-solid fa-print"></i></a>
            <a href="kwitansi_cetak.php?id=<?= $l['id'] ?>" target="_blank" class="btn-mini" title="Cetak Kwitansi"><i class="fa-solid fa-receipt"></i></a>
        </div>
    </td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>

<script>
document.getElementById('jamaahSelect').addEventListener('change', function(){
    const opt = this.options[this.selectedIndex];
    const harga = opt.getAttribute('data-harga');
    if (harga && harga !== '0') document.getElementById('jumlahTagihan').value = harga;
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
