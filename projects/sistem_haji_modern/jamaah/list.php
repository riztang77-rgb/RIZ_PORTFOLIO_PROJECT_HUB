<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$search = trim($_GET['q'] ?? '');
$filterPembayaran = $_GET['pembayaran'] ?? '';
$filterDokumen = $_GET['dokumen'] ?? '';
$filterPaket = $_GET['paket'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$sqlBase = " FROM jamaah j LEFT JOIN paket p ON j.paket_id = p.id WHERE 1=1";
$params = [];

if ($search !== '') {
    $sqlBase .= " AND (j.nama_lengkap LIKE ? OR j.no_pendaftaran LIKE ? OR j.nik LIKE ? OR j.no_hp LIKE ? OR j.email LIKE ?)";
    $term = "%$search%";
    array_push($params, $term, $term, $term, $term, $term);
}
if (in_array($filterPembayaran, ['belum_bayar','dp','cicilan','lunas'], true)) { $sqlBase .= " AND j.status_pembayaran = ?"; $params[] = $filterPembayaran; }
if (in_array($filterDokumen, ['belum_lengkap','lengkap'], true)) { $sqlBase .= " AND j.status_dokumen = ?"; $params[] = $filterDokumen; }
if ($filterPaket !== '') { $sqlBase .= " AND j.paket_id = ?"; $params[] = $filterPaket; }

$countStmt = $pdo->prepare("SELECT COUNT(*)" . $sqlBase);
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT j.*, p.nama_paket" . $sqlBase . " ORDER BY j.created_at DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$jamaahList = $stmt->fetchAll();
$paketOptions = $pdo->query("SELECT id, nama_paket FROM paket ORDER BY nama_paket")->fetchAll();

$pageTitle = 'Manajemen Jamaah';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-heading" style="margin-top:-10px;margin-bottom:18px;">
    <a href="form.php" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Tambah Jamaah</a>
</div>

<?php if (isset($_GET['success'])): ?>
<div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;">
    <i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span><?= e($_GET['success']) ?></span>
</div>
<?php endif; ?>

<form method="GET" class="filter-bar">
    <input type="text" name="q" placeholder="Cari nama, no pendaftaran, NIK, HP, atau Gmail..." value="<?= e($search) ?>">
    <select name="pembayaran">
        <option value="">Semua Status Bayar</option>
        <option value="belum_bayar" <?= $filterPembayaran=='belum_bayar'?'selected':'' ?>>Belum Bayar</option>
        <option value="dp" <?= $filterPembayaran=='dp'?'selected':'' ?>>DP</option>
        <option value="cicilan" <?= $filterPembayaran=='cicilan'?'selected':'' ?>>Cicilan</option>
        <option value="lunas" <?= $filterPembayaran=='lunas'?'selected':'' ?>>Lunas</option>
    </select>
    <select name="dokumen">
        <option value="">Semua Status Dokumen</option>
        <option value="belum_lengkap" <?= $filterDokumen=='belum_lengkap'?'selected':'' ?>>Belum Lengkap</option>
        <option value="lengkap" <?= $filterDokumen=='lengkap'?'selected':'' ?>>Lengkap</option>
    </select>
    <select name="paket">
        <option value="">Semua Paket</option>
        <?php foreach ($paketOptions as $p): ?>
        <option value="<?= e($p['id']) ?>" <?= $filterPaket==$p['id']?'selected':'' ?>><?= e($p['nama_paket']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn-secondary"><i class="fa-solid fa-filter"></i> Filter</button>
    <?php if ($search !== '' || $filterPembayaran !== '' || $filterDokumen !== '' || $filterPaket !== ''): ?>
        <a href="list.php" class="btn-secondary" title="Reset filter"><i class="fa-solid fa-rotate-left"></i></a>
    <?php endif; ?>
</form>

<div style="font-size:13px;color:var(--text-400);margin:12px 0 8px;">
    Menampilkan <b><?= $totalRows ? $offset + 1 : 0 ?>–<?= min($offset + $perPage, $totalRows) ?></b> dari <b><?= $totalRows ?></b> jamaah
    <?php if ($search !== ''): ?> · Hasil pencarian untuk <b>“<?= e($search) ?>”</b><?php endif; ?>
</div>

<div class="table-wrap">
<table>
<thead><tr>
    <th>No. Pendaftaran</th><th>Nama Jamaah</th><th>Paket</th><th>Status Bayar</th><th>Dokumen</th><th>Keberangkatan</th><th style="text-align:right">Aksi</th>
</tr></thead>
<tbody>
<?php if (empty($jamaahList)): ?>
<tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-user-slash"></i>Tidak ada data jamaah ditemukan.</div></td></tr>
<?php else: foreach ($jamaahList as $j): ?>
<tr>
    <td><b><?= e($j['no_pendaftaran']) ?></b></td>
    <td><?= e($j['nama_lengkap']) ?><div style="font-size:11.5px;color:var(--text-400)"><?= e($j['no_hp']) ?></div></td>
    <td><?= e($j['nama_paket'] ?? '-') ?></td>
    <td><?= badgeStatusPembayaran($j['status_pembayaran']) ?></td>
    <td><?= badgeStatusDokumen($j['status_dokumen']) ?></td>
    <td><?= badgeStatusKeberangkatan($j['status_keberangkatan']) ?></td>
    <td><div class="table-actions" style="justify-content:flex-end">
        <a href="detail.php?id=<?= $j['id'] ?>" class="btn-mini" title="Detail"><i class="fa-solid fa-eye"></i></a>
        <a href="form.php?id=<?= $j['id'] ?>" class="btn-mini" title="Edit"><i class="fa-solid fa-pen"></i></a>
        <?php if (hasRole('admin')): ?><a href="delete.php?id=<?= $j['id'] ?>" class="btn-mini danger confirm-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
    </div></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>

<?php if ($totalPages > 1): ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;gap:10px;flex-wrap:wrap;">
    <div style="font-size:13px;color:var(--text-400);">Halaman <?= $page ?> dari <?= $totalPages ?></div>
    <div style="display:flex;gap:6px;flex-wrap:wrap;">
        <?php
        $query = $_GET;
        for ($i = 1; $i <= $totalPages; $i++):
            if ($i > 1 && $i < $totalPages && abs($i - $page) > 2) continue;
            $query['page'] = $i;
            $url = 'list.php?' . http_build_query($query);
        ?>
            <a href="<?= e($url) ?>" class="btn-mini" style="min-width:36px;text-align:center;<?= $i === $page ? 'background:var(--primary);color:#fff;' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
