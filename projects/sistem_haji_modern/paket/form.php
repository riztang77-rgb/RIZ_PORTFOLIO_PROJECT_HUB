<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin');

$id = $_GET['id'] ?? null;
$data = ['kode_paket'=>'','nama_paket'=>'','jenis'=>'Reguler','harga'=>'','fasilitas'=>'','hotel'=>'','transportasi'=>'','maskapai'=>'','tanggal_keberangkatan'=>'','tanggal_kepulangan'=>'','kuota'=>'','status'=>'buka'];
$isEdit = false;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM paket WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $data = $found; $isEdit = true; }
}
$pageTitle = $isEdit ? 'Edit Paket' : 'Tambah Paket';
include __DIR__ . '/../includes/header.php';
?>
<div class="panel">
<form method="POST" action="save.php">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <div class="form-grid">
        <div class="form-group"><label>Kode Paket</label><input type="text" name="kode_paket" required value="<?= e($data['kode_paket']) ?>" placeholder="cth: HR-2027-02"></div>
        <div class="form-group"><label>Nama Paket</label><input type="text" name="nama_paket" required value="<?= e($data['nama_paket']) ?>"></div>
        <div class="form-group">
            <label>Jenis</label>
            <select name="jenis">
                <?php foreach (['Reguler','Plus','VIP','Umroh'] as $j): ?>
                <option <?= $data['jenis']==$j?'selected':'' ?>><?= $j ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" required value="<?= e($data['harga']) ?>"></div>
        <div class="form-group"><label>Hotel</label><input type="text" name="hotel" value="<?= e($data['hotel']) ?>"></div>
        <div class="form-group"><label>Transportasi</label><input type="text" name="transportasi" value="<?= e($data['transportasi']) ?>"></div>
        <div class="form-group"><label>Maskapai</label><input type="text" name="maskapai" value="<?= e($data['maskapai']) ?>"></div>
        <div class="form-group"><label>Kuota</label><input type="number" name="kuota" required value="<?= e($data['kuota']) ?>"></div>
        <div class="form-group"><label>Tanggal Keberangkatan</label><input type="date" name="tanggal_keberangkatan" value="<?= e($data['tanggal_keberangkatan']) ?>"></div>
        <div class="form-group"><label>Tanggal Kepulangan</label><input type="date" name="tanggal_kepulangan" value="<?= e($data['tanggal_kepulangan']) ?>"></div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <?php foreach (['buka'=>'Buka','tutup'=>'Tutup','selesai'=>'Selesai'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $data['status']==$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group full"><label>Fasilitas</label><textarea name="fasilitas" rows="2"><?= e($data['fasilitas']) ?></textarea></div>
        <div class="form-actions">
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Paket</button>
            <a href="list.php" class="btn-secondary">Batal</a>
        </div>
    </div>
</form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
