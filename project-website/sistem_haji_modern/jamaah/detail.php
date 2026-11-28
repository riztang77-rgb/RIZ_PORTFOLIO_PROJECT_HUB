<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT j.*, p.nama_paket, p.harga FROM jamaah j LEFT JOIN paket p ON j.paket_id = p.id WHERE j.id = ?");
$stmt->execute([$id]);
$j = $stmt->fetch();
if (!$j) { header('Location: list.php'); exit; }

$pembayaran = $pdo->prepare("SELECT * FROM pembayaran WHERE jamaah_id = ? ORDER BY tanggal DESC");
$pembayaran->execute([$id]);
$pembayaranList = $pembayaran->fetchAll();
$totalDibayar = array_sum(array_column($pembayaranList, 'jumlah'));

$dokumen = $pdo->prepare("SELECT * FROM dokumen WHERE jamaah_id = ?");
$dokumen->execute([$id]);
$dokumenList = $dokumen->fetchAll();

$pageTitle = 'Detail Jamaah';
include __DIR__ . '/../includes/header.php';
?>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">Informasi Jamaah <a href="form.php?id=<?= $j['id'] ?>" class="btn-secondary" style="padding:6px 12px;font-size:12px"><i class="fa-solid fa-pen"></i> Edit</a></div>
        <div class="form-grid">
            <div><small style="color:var(--text-400)">No. Pendaftaran</small><div><b><?= e($j['no_pendaftaran']) ?></b></div></div>
            <div><small style="color:var(--text-400)">Nama Lengkap</small><div><b><?= e($j['nama_lengkap']) ?></b></div></div>
            <div><small style="color:var(--text-400)">NIK</small><div><?= e($j['nik']) ?></div></div>
            <div><small style="color:var(--text-400)">Jenis Kelamin</small><div><?= $j['jenis_kelamin']=='L'?'Laki-laki':'Perempuan' ?></div></div>
            <div><small style="color:var(--text-400)">Tempat, Tanggal Lahir</small><div><?= e($j['tempat_lahir']) ?>, <?= tanggalIndo($j['tanggal_lahir']) ?></div></div>
            <div><small style="color:var(--text-400)">No. HP</small><div><?= e($j['no_hp']) ?></div></div>
            <div><small style="color:var(--text-400)">Email</small><div><?= e($j['email']) ?></div></div>
            <div><small style="color:var(--text-400)">Kontak Darurat</small><div><?= e($j['nama_kontak_darurat']) ?> (<?= e($j['hp_kontak_darurat']) ?>)</div></div>
            <div class="form-group full"><small style="color:var(--text-400)">Alamat</small><div><?= e($j['alamat']) ?></div></div>
            <?php if ($j['catatan']): ?><div class="form-group full"><small style="color:var(--text-400)">Catatan</small><div><?= e($j['catatan']) ?></div></div><?php endif; ?>
        </div>
    </div>

    <div class="panel">
        <div class="panel-title">Status</div>
        <p style="margin-bottom:10px">Paket: <b><?= e($j['nama_paket'] ?? '-') ?></b></p>
        <p style="margin-bottom:10px">Pembayaran: <?= badgeStatusPembayaran($j['status_pembayaran']) ?></p>
        <p style="margin-bottom:10px">Dokumen: <?= badgeStatusDokumen($j['status_dokumen']) ?></p>
        <p style="margin-bottom:10px">Keberangkatan: <?= badgeStatusKeberangkatan($j['status_keberangkatan']) ?></p>
        <hr style="border:none;border-top:1px solid var(--border);margin:14px 0">
        <p style="font-size:12.5px;color:var(--text-400)">Total Tagihan Paket</p>
        <p style="font-size:19px;font-weight:800"><?= rupiah($j['harga'] ?? 0) ?></p>
        <p style="font-size:12.5px;color:var(--text-400);margin-top:8px">Total Sudah Dibayar</p>
        <p style="font-size:19px;font-weight:800;color:var(--success)"><?= rupiah($totalDibayar) ?></p>
        <p style="font-size:12.5px;color:var(--text-400);margin-top:8px">Sisa Tagihan</p>
        <p style="font-size:19px;font-weight:800;color:var(--danger)"><?= rupiah(max(0,($j['harga'] ?? 0) - $totalDibayar)) ?></p>
    </div>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">Riwayat Pembayaran <a href="payment_form.php?jamaah_id=<?= $j['id'] ?>" class="btn-primary" style="padding:6px 12px;font-size:12px"><i class="fa-solid fa-plus"></i> Tambah Pembayaran</a></div>
        <?php if (isset($_GET['payment_success'])): ?><div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:12px"><i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span>Pembayaran berhasil disimpan.</span></div><?php endif; ?>
        <?php if (isset($_GET['payment_deleted'])): ?><div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:12px"><i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span>Pembayaran berhasil dihapus.</span></div><?php endif; ?>
        <?php if (isset($_GET['payment_error'])): ?><div class="notif-item notif-info" style="background:rgba(220,70,70,.08);border-radius:10px;margin-bottom:12px"><i class="fa-solid fa-circle-exclamation" style="color:var(--danger)"></i><span><?= e($_GET['payment_error']) ?></span></div><?php endif; ?>
        <?php if (empty($pembayaranList)): ?>
            <div class="empty-state"><i class="fa-solid fa-receipt"></i>Belum ada pembayaran tercatat.</div>
        <?php else: ?>
        <div class="table-wrap" style="box-shadow:none">
        <table>
            <thead><tr><th>Tanggal</th><th>Jenis</th><th>Metode</th><th>Jumlah</th><th>Keterangan</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($pembayaranList as $p): ?>
            <tr><td><?= tanggalIndo($p['tanggal']) ?></td><td><?= e($p['jenis_pembayaran']) ?></td><td><?= e($p['metode']) ?></td><td style="font-weight:700;color:var(--success)"><?= rupiah($p['jumlah']) ?></td><td><?= e($p['keterangan'] ?: '-') ?></td><td style="white-space:nowrap"><a href="payment_form.php?id=<?= $p['id'] ?>" class="btn-secondary" style="padding:5px 8px;font-size:12px"><i class="fa-solid fa-pen"></i></a> <form method="POST" action="payment_delete.php" style="display:inline" onsubmit="return confirm('Hapus pembayaran ini? Total pembayaran akan dihitung ulang.');"><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="jamaah_id" value="<?= $j['id'] ?>"><button type="submit" class="btn-secondary" style="padding:5px 8px;font-size:12px;color:var(--danger)"><i class="fa-solid fa-trash"></i></button></form></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-title">Dokumen</div>
        <?php if (empty($dokumenList)): ?>
            <div class="empty-state"><i class="fa-solid fa-file-circle-question"></i>Belum ada dokumen diunggah.</div>
        <?php else: foreach ($dokumenList as $d): ?>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                <span><?= e($d['jenis_dokumen']) ?></span>
                <span class="badge badge-<?= $d['status']=='sudah_upload'||$d['status']=='terverifikasi'?'success':'danger' ?>"><?= ucfirst(str_replace('_',' ',$d['status'])) ?></span>
            </div>
        <?php endforeach; endif; ?>
        <a href="<?= BASE_URL ?>dokumen/index.php?jamaah_id=<?= $j['id'] ?>" class="btn-secondary" style="margin-top:14px;display:inline-block">Kelola Dokumen</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
