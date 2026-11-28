<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$jamaahId = $_GET['jamaah_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file_dokumen'])) {
    $jamaahId = $_POST['jamaah_id'];
    $jenis = $_POST['jenis_dokumen'];
    $file = $_FILES['file_dokumen'];

    if ($file['error'] === 0) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = 'dok_' . $jamaahId . '_' . preg_replace('/[^a-z0-9]/i','',$jenis) . '_' . time() . '.' . $ext;
        $uploadPath = __DIR__ . '/../assets/uploads/dokumen/' . $newName;
        move_uploaded_file($file['tmp_name'], $uploadPath);

        // cek apakah dokumen jenis ini sudah ada untuk jamaah tsb
        $cek = $pdo->prepare("SELECT id FROM dokumen WHERE jamaah_id = ? AND jenis_dokumen = ?");
        $cek->execute([$jamaahId, $jenis]);
        $existing = $cek->fetch();

        if ($existing) {
            $pdo->prepare("UPDATE dokumen SET nama_file=?, path_file=?, status='sudah_upload', uploaded_at=NOW() WHERE id=?")
                ->execute([$file['name'], 'assets/uploads/dokumen/'.$newName, $existing['id']]);
        } else {
            $pdo->prepare("INSERT INTO dokumen (jamaah_id, jenis_dokumen, nama_file, path_file, status, uploaded_at) VALUES (?,?,?,?,'sudah_upload',NOW())")
                ->execute([$jamaahId, $jenis, $file['name'], 'assets/uploads/dokumen/'.$newName]);
        }

        // update status_dokumen jamaah otomatis jika semua jenis wajib sudah lengkap
        $wajib = ['KTP','KK','Paspor','Foto'];
        $placeholders = implode(',', array_fill(0, count($wajib), '?'));
        $stmtCount = $pdo->prepare("SELECT COUNT(DISTINCT jenis_dokumen) c FROM dokumen WHERE jamaah_id = ? AND jenis_dokumen IN ($placeholders) AND status != 'belum_upload'");
        $stmtCount->execute([$jamaahId, ...$wajib]);
        $countLengkap = $stmtCount->fetch()['c'];
        $statusBaru = $countLengkap >= count($wajib) ? 'lengkap' : 'belum_lengkap';
        $pdo->prepare("UPDATE jamaah SET status_dokumen = ? WHERE id = ?")->execute([$statusBaru, $jamaahId]);

        logActivity($pdo, currentUser()['id'], "Mengunggah dokumen $jenis");
    }
    header('Location: index.php?jamaah_id=' . $jamaahId . '&success=1');
    exit;
}

$jamaahOptions = $pdo->query("SELECT id, nama_lengkap, no_pendaftaran, status_dokumen FROM jamaah ORDER BY nama_lengkap")->fetchAll();

$dokumenList = [];
if ($jamaahId) {
    $stmt = $pdo->prepare("SELECT * FROM dokumen WHERE jamaah_id = ?");
    $stmt->execute([$jamaahId]);
    $dokumenList = $stmt->fetchAll();
}
$jenisWajib = ['KTP','KK','Paspor','Buku Nikah','Kartu Kuning','Foto','Surat Mahram'];
$dokumenByJenis = [];
foreach ($dokumenList as $d) $dokumenByJenis[$d['jenis_dokumen']] = $d;

$pageTitle = 'Dokumen Jamaah';
include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;">
    <i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span>Dokumen berhasil diunggah.</span>
</div>
<?php endif; ?>

<div class="panel" style="margin-bottom:22px">
    <form method="GET" class="filter-bar" style="margin-bottom:0">
        <select name="jamaah_id" onchange="this.form.submit()" style="flex:1">
            <option value="">— Pilih Jamaah untuk kelola dokumen —</option>
            <?php foreach ($jamaahOptions as $j): ?>
            <option value="<?= $j['id'] ?>" <?= $jamaahId==$j['id']?'selected':'' ?>><?= e($j['nama_lengkap']) ?> (<?= e($j['no_pendaftaran']) ?>) — <?= $j['status_dokumen']=='lengkap'?'Lengkap':'Belum Lengkap' ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if ($jamaahId): ?>
<div class="doc-grid">
<?php foreach ($jenisWajib as $jenis):
    $d = $dokumenByJenis[$jenis] ?? null;
    $status = $d['status'] ?? 'belum_upload';
?>
<div class="doc-card">
    <div class="doc-name"><?= e($jenis) ?></div>
    <span class="badge badge-<?= $status=='belum_upload' ? 'danger' : 'success' ?>" style="margin-bottom:12px;display:inline-block">
        <?= $status=='belum_upload' ? 'Belum Tersedia' : ($status=='terverifikasi' ? 'Terverifikasi' : 'Sudah Upload') ?>
    </span>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="jamaah_id" value="<?= $jamaahId ?>">
        <input type="hidden" name="jenis_dokumen" value="<?= e($jenis) ?>">
        <input type="file" name="file_dokumen" required style="font-size:12px;margin-bottom:8px;width:100%">
        <button type="submit" class="btn-secondary" style="width:100%;font-size:12px;padding:8px"><i class="fa-solid fa-upload"></i> Upload</button>
    </form>
    <?php if ($d && $d['nama_file']): ?>
        <p style="font-size:11px;color:var(--text-400);margin-top:8px"><i class="fa-solid fa-paperclip"></i> <?= e($d['nama_file']) ?></p>
    <?php endif; ?>
</div>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="upload-box">
    <i class="fa-solid fa-file-shield"></i>
    <p>Pilih jamaah terlebih dahulu untuk mengunggah / melihat status dokumen.</p>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
