<?php
/**
 * Fungsi-fungsi bantu global
 */

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function tanggalIndo($tanggal, $withTime = false) {
    if (!$tanggal) return '-';
    $bulan = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun','07'=>'Jul','08'=>'Agu','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'];
    $ts = strtotime($tanggal);
    $result = date('d', $ts) . ' ' . $bulan[date('m', $ts)] . ' ' . date('Y', $ts);
    if ($withTime) $result .= ' ' . date('H:i', $ts);
    return $result;
}

function generateNomor($prefix, $pdo, $table, $column) {
    $tahun = date('Y');
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM $table WHERE $column LIKE ?");
    $stmt->execute(["$prefix-$tahun-%"]);
    $count = (int)$stmt->fetch()['total'] + 1;
    return $prefix . '-' . $tahun . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
}

function badgeStatusPembayaran($status) {
    $map = [
        'belum_bayar' => ['Belum Bayar', 'danger'],
        'dp'          => ['DP', 'warning'],
        'cicilan'     => ['Cicilan', 'info'],
        'lunas'       => ['Lunas', 'success'],
    ];
    [$label, $color] = $map[$status] ?? [$status, 'secondary'];
    return "<span class=\"badge badge-$color\">$label</span>";
}

function badgeStatusDokumen($status) {
    $map = [
        'belum_lengkap' => ['Belum Lengkap', 'danger'],
        'lengkap'       => ['Lengkap', 'success'],
    ];
    [$label, $color] = $map[$status] ?? [$status, 'secondary'];
    return "<span class=\"badge badge-$color\">$label</span>";
}

function badgeStatusKeberangkatan($status) {
    $map = [
        'menunggu'  => ['Menunggu', 'secondary'],
        'siap'      => ['Siap Berangkat', 'info'],
        'berangkat' => ['Berangkat', 'primary'],
        'pulang'    => ['Sudah Pulang', 'success'],
        'batal'     => ['Batal', 'danger'],
    ];
    [$label, $color] = $map[$status] ?? [$status, 'secondary'];
    return "<span class=\"badge badge-$color\">$label</span>";
}

function logActivity($pdo, $userId, $text) {
    $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, aktivitas) VALUES (?, ?)");
    $stmt->execute([$userId, $text]);
}

function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}
