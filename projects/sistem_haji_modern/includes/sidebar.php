<?php $role = currentUser()['role']; $current = basename($_SERVER['PHP_SELF']); $dir = basename(dirname($_SERVER['PHP_SELF'])); ?>
<aside class="sidebar" id="sidebarEl">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fa-solid fa-kaaba"></i></div>
        <div class="brand-text">
            <span class="brand-title">Haji Modern</span>
            <span class="brand-sub">Manajemen Terpadu</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-group-label">Utama</div>
        <a href="<?= BASE_URL ?>dashboard.php" class="nav-item <?= $current=='dashboard.php'?'active':'' ?>">
            <i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span>
        </a>

        <div class="nav-group-label">Data</div>
        <a href="<?= BASE_URL ?>jamaah/list.php" class="nav-item <?= $dir=='jamaah'?'active':'' ?>">
            <i class="fa-solid fa-users"></i> <span>Manajemen Jamaah</span>
        </a>
        <a href="<?= BASE_URL ?>paket/list.php" class="nav-item <?= $dir=='paket'?'active':'' ?>">
            <i class="fa-solid fa-suitcase-rolling"></i> <span>Paket Haji</span>
        </a>
        <a href="<?= BASE_URL ?>jadwal/index.php" class="nav-item <?= $dir=='jadwal'?'active':'' ?>">
            <i class="fa-solid fa-calendar-days"></i> <span>Jadwal & Keberangkatan</span>
        </a>
        <a href="<?= BASE_URL ?>dokumen/index.php" class="nav-item <?= $dir=='dokumen'?'active':'' ?>">
            <i class="fa-solid fa-file-shield"></i> <span>Dokumen Jamaah</span>
        </a>

        <?php if (hasRole('admin','finance','pimpinan')): ?>
        <div class="nav-group-label">Keuangan</div>
        <a href="<?= BASE_URL ?>keuangan/pemasukan.php" class="nav-item <?= $current=='pemasukan.php'?'active':'' ?>">
            <i class="fa-solid fa-arrow-trend-up"></i> <span>Pemasukan</span>
        </a>
        <a href="<?= BASE_URL ?>keuangan/pengeluaran.php" class="nav-item <?= $current=='pengeluaran.php'?'active':'' ?>">
            <i class="fa-solid fa-arrow-trend-down"></i> <span>Pengeluaran</span>
        </a>
        <a href="<?= BASE_URL ?>keuangan/invoice.php" class="nav-item <?= $current=='invoice.php'?'active':'' ?>">
            <i class="fa-solid fa-file-invoice-dollar"></i> <span>Invoice & Kwitansi</span>
        </a>
        <a href="<?= BASE_URL ?>laporan/index.php" class="nav-item <?= $dir=='laporan'?'active':'' ?>">
            <i class="fa-solid fa-chart-column"></i> <span>Laporan</span>
        </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <i class="fa-solid fa-moon-stars"></i> Sistem Haji Modern v1.0
    </div>
</aside>
