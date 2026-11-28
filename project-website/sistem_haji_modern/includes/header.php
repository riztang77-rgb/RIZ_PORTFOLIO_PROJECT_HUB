<?php
/**
 * Header - dipanggil setelah requireLogin()
 * Variabel opsional: $pageTitle
 */
$pageTitle = $pageTitle ?? 'Dashboard';
$user = currentUser();

// Hitung notifikasi otomatis (real-time, tidak disimpan permanen supaya selalu update)
$notifCount = 0;
$notifItems = [];
if (isset($pdo)) {
    $belumLunas = $pdo->query("SELECT COUNT(*) c FROM jamaah WHERE status_pembayaran != 'lunas'")->fetch()['c'];
    $belumDokumen = $pdo->query("SELECT COUNT(*) c FROM jamaah WHERE status_dokumen = 'belum_lengkap'")->fetch()['c'];
    if ($belumLunas > 0) { $notifItems[] = ['warning', "$belumLunas jamaah belum melunasi pembayaran."]; $notifCount++; }
    if ($belumDokumen > 0) { $notifItems[] = ['info', "$belumDokumen jamaah belum melengkapi dokumen."]; $notifCount++; }
    $keberangkatanDekat = $pdo->query("SELECT nama_paket, DATEDIFF(tanggal_keberangkatan, CURDATE()) as sisa FROM paket WHERE tanggal_keberangkatan >= CURDATE() AND DATEDIFF(tanggal_keberangkatan, CURDATE()) <= 30 ORDER BY tanggal_keberangkatan ASC")->fetchAll();
    foreach ($keberangkatanDekat as $kb) {
        $notifItems[] = ['danger', "Keberangkatan paket {$kb['nama_paket']} tinggal {$kb['sisa']} hari."];
        $notifCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> — Sistem Haji Modern</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="main-content">
        <header class="topbar">
            <button class="btn-icon" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>

            <div class="global-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="globalSearchInput" placeholder="Cari jamaah, invoice, transaksi, paket...">
                <div class="search-results" id="globalSearchResults"></div>
            </div>

            <div class="topbar-actions">
                <div class="quick-action-wrap">
                    <button class="btn-primary btn-sm" id="quickActionBtn"><i class="fa-solid fa-plus"></i> Quick Action</button>
                    <div class="quick-action-menu" id="quickActionMenu">
                        <a href="<?= BASE_URL ?>jamaah/form.php"><i class="fa-solid fa-user-plus"></i> Tambah Jamaah</a>
                        <a href="<?= BASE_URL ?>keuangan/pemasukan.php"><i class="fa-solid fa-hand-holding-dollar"></i> Catat Pembayaran</a>
                        <a href="<?= BASE_URL ?>keuangan/pengeluaran.php"><i class="fa-solid fa-money-bill-transfer"></i> Tambah Pengeluaran</a>
                        <a href="<?= BASE_URL ?>keuangan/invoice.php"><i class="fa-solid fa-file-invoice"></i> Buat Invoice</a>
                    </div>
                </div>

                <div class="notif-wrap">
                    <button class="btn-icon" id="notifBtn">
                        <i class="fa-solid fa-bell"></i>
                        <?php if ($notifCount > 0): ?><span class="notif-dot"><?= $notifCount ?></span><?php endif; ?>
                    </button>
                    <div class="notif-menu" id="notifMenu">
                        <div class="notif-menu-title">Notifikasi</div>
                        <?php if (empty($notifItems)): ?>
                            <div class="notif-empty">Tidak ada notifikasi baru 🎉</div>
                        <?php else: foreach ($notifItems as $n): ?>
                            <div class="notif-item notif-<?= $n[0] ?>">
                                <i class="fa-solid <?= $n[0]=='danger' ? 'fa-plane-departure' : ($n[0]=='info' ? 'fa-file-lines' : 'fa-triangle-exclamation') ?>"></i>
                                <span><?= e($n[1]) ?></span>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <div class="user-chip">
                    <div class="user-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
                    <div class="user-meta">
                        <div class="user-name"><?= e($user['nama']) ?></div>
                        <div class="user-role"><?= e(ucfirst($user['role'])) ?></div>
                    </div>
                    <a href="<?= BASE_URL ?>logout.php" class="btn-icon" title="Keluar"><i class="fa-solid fa-right-from-bracket"></i></a>
                </div>
            </div>
        </header>

        <main class="page-content">
            <div class="page-heading">
                <h1><?= e($pageTitle) ?></h1>
            </div>
