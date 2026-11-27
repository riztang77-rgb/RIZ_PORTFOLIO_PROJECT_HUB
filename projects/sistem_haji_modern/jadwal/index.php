<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO jadwal (paket_id, jenis, judul, tanggal, waktu, lokasi, keterangan) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$_POST['paket_id'], $_POST['jenis'], trim($_POST['judul']), $_POST['tanggal'], $_POST['waktu'] ?: null, trim($_POST['lokasi']), trim($_POST['keterangan'])]);
    logActivity($pdo, currentUser()['id'], 'Menambahkan jadwal: ' . $_POST['judul']);
    header('Location: index.php?success=1');
    exit;
}

$filterPaket = $_GET['paket'] ?? '';
$sql = "SELECT jd.*, p.nama_paket FROM jadwal jd JOIN paket p ON jd.paket_id = p.id WHERE 1=1";
$params = [];
if ($filterPaket) { $sql .= " AND jd.paket_id = ?"; $params[] = $filterPaket; }
$sql .= " ORDER BY jd.tanggal ASC, jd.waktu ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jadwalList = $stmt->fetchAll();

$paketOptions = $pdo->query("SELECT id, nama_paket FROM paket ORDER BY nama_paket")->fetchAll();
$pageTitle = 'Jadwal & Keberangkatan';
include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;">
    <i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span>Jadwal berhasil ditambahkan.</span>
</div>
<?php endif; ?>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">Timeline Jadwal <small>Manasik · Penerbangan · Hotel · Transportasi</small></div>
        <form method="GET" style="margin-bottom:16px">
            <select name="paket" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid var(--border);border-radius:8px">
                <option value="">Semua Paket</option>
                <?php foreach ($paketOptions as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $filterPaket==$p['id']?'selected':'' ?>><?= e($p['nama_paket']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if (empty($jadwalList)): ?>
            <div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i>Belum ada jadwal.</div>
        <?php else: ?>
        <div class="timeline">
            <?php foreach ($jadwalList as $jd):
                $icon = ['Manasik'=>'fa-mosque','Penerbangan'=>'fa-plane','Hotel'=>'fa-hotel','Transportasi'=>'fa-bus','Lainnya'=>'fa-circle-dot'][$jd['jenis']] ?? 'fa-circle-dot';
            ?>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-date"><?= tanggalIndo($jd['tanggal']) ?><?= $jd['waktu'] ? ' • '.substr($jd['waktu'],0,5) : '' ?></div>
                <div class="timeline-title"><i class="fa-solid <?= $icon ?>"></i> <?= e($jd['judul']) ?></div>
                <div class="timeline-meta"><?= e($jd['nama_paket']) ?> <?= $jd['lokasi'] ? '— '.e($jd['lokasi']) : '' ?></div>
                <?php if ($jd['keterangan']): ?><div class="timeline-meta" style="color:var(--text-400)"><?= e($jd['keterangan']) ?></div><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-title">Tambah Jadwal</div>
        <form method="POST">
            <div class="form-group" style="margin-bottom:14px">
                <label>Paket</label>
                <select name="paket_id" required>
                    <?php foreach ($paketOptions as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= e($p['nama_paket']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:14px">
                <label>Jenis</label>
                <select name="jenis">
                    <option>Manasik</option><option>Penerbangan</option><option>Hotel</option><option>Transportasi</option><option>Lainnya</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:14px">
                <label>Judul</label>
                <input type="text" name="judul" required placeholder="cth: Manasik Pertemuan 2">
            </div>
            <div class="form-group" style="margin-bottom:14px">
                <label>Tanggal</label>
                <input type="date" name="tanggal" required>
            </div>
            <div class="form-group" style="margin-bottom:14px">
                <label>Waktu</label>
                <input type="time" name="waktu">
            </div>
            <div class="form-group" style="margin-bottom:14px">
                <label>Lokasi</label>
                <input type="text" name="lokasi">
            </div>
            <div class="form-group" style="margin-bottom:14px">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="2"></textarea>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center"><i class="fa-solid fa-floppy-disk"></i> Simpan Jadwal</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
