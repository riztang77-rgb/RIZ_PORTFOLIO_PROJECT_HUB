<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin','finance','pimpinan');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noTransaksi = generateNomor('TRX', $pdo, 'pembayaran', 'no_transaksi');
    $stmt = $pdo->prepare("INSERT INTO pembayaran (no_transaksi, jamaah_id, tanggal, jumlah, metode, jenis_pembayaran, keterangan, dicatat_oleh) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $noTransaksi, $_POST['jamaah_id'], $_POST['tanggal'], str_replace('.','',$_POST['jumlah']),
        $_POST['metode'], $_POST['jenis_pembayaran'], trim($_POST['keterangan']), currentUser()['id']
    ]);

    // auto update status pembayaran jamaah jika lunas
    $j = $pdo->prepare("SELECT j.id, p.harga, (SELECT COALESCE(SUM(jumlah),0) FROM pembayaran WHERE jamaah_id=j.id) as total_bayar FROM jamaah j LEFT JOIN paket p ON j.paket_id=p.id WHERE j.id=?");
    $j->execute([$_POST['jamaah_id']]);
    $row = $j->fetch();
    if ($row) {
        $newStatus = $row['total_bayar'] >= $row['harga'] && $row['harga'] > 0 ? 'lunas' : 'cicilan';
        $pdo->prepare("UPDATE jamaah SET status_pembayaran = ? WHERE id = ?")->execute([$newStatus, $row['id']]);
    }
    logActivity($pdo, currentUser()['id'], "Mencatat pembayaran $noTransaksi sebesar " . rupiah($_POST['jumlah']));
    header('Location: pemasukan.php?success=1');
    exit;
}

$jamaahOptions = $pdo->query("SELECT id, nama_lengkap, no_pendaftaran FROM jamaah ORDER BY nama_lengkap")->fetchAll();
$list = $pdo->query("SELECT pb.*, j.nama_lengkap FROM pembayaran pb JOIN jamaah j ON pb.jamaah_id = j.id ORDER BY pb.tanggal DESC, pb.id DESC LIMIT 50")->fetchAll();
$totalPemasukan = $pdo->query("SELECT COALESCE(SUM(jumlah),0) t FROM pembayaran")->fetch()['t'];

$pageTitle = 'Pemasukan';
include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;">
    <i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span>Pembayaran berhasil dicatat.</span>
</div>
<?php endif; ?>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">Catat Pembayaran Baru</div>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group full">
                    <label>Jamaah</label>
                    <select name="jamaah_id" required>
                        <option value="">— Pilih Jamaah —</option>
                        <?php foreach ($jamaahOptions as $j): ?>
                        <option value="<?= $j['id'] ?>"><?= e($j['nama_lengkap']) ?> (<?= e($j['no_pendaftaran']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" required min="0" placeholder="cth: 5000000">
                </div>
                <div class="form-group">
                    <label>Jenis Pembayaran</label>
                    <select name="jenis_pembayaran">
                        <option value="DP">DP</option>
                        <option value="Cicilan" selected>Cicilan</option>
                        <option value="Pelunasan">Pelunasan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Metode</label>
                    <select name="metode">
                        <option>Transfer Bank</option><option>Cash</option><option>EDC</option><option>Lainnya</option>
                    </select>
                </div>
                <div class="form-group full">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" placeholder="Opsional">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Pembayaran</button>
                </div>
            </div>
        </form>
    </div>
    <div class="panel">
        <div class="panel-title">Ringkasan</div>
        <p style="font-size:12.5px;color:var(--text-400)">Total Seluruh Pemasukan</p>
        <p style="font-size:24px;font-weight:800;color:var(--success)"><?= rupiah($totalPemasukan) ?></p>
    </div>
</div>

<div class="table-wrap">
<table>
<thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Jamaah</th><th>Jenis</th><th>Metode</th><th>Jumlah</th></tr></thead>
<tbody>
<?php if (empty($list)): ?>
<tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-receipt"></i>Belum ada transaksi pemasukan.</div></td></tr>
<?php else: foreach ($list as $l): ?>
<tr>
    <td><b><?= e($l['no_transaksi']) ?></b></td>
    <td><?= tanggalIndo($l['tanggal']) ?></td>
    <td><?= e($l['nama_lengkap']) ?></td>
    <td><?= e($l['jenis_pembayaran']) ?></td>
    <td><?= e($l['metode']) ?></td>
    <td style="color:var(--success);font-weight:700"><?= rupiah($l['jumlah']) ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
