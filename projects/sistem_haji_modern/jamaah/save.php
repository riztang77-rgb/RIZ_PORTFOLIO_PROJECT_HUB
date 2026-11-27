<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: list.php'); exit; }

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama_lengkap'] ?? '');
$nik = trim($_POST['nik'] ?? '');
$noHp = trim($_POST['no_hp'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($nama === '' || $nik === '' || $noHp === '' || $email === '') {
    exit('Nama, NIK, nomor WhatsApp, dan Gmail wajib diisi.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/i', $email)) {
    exit('Gmail wajib menggunakan alamat @gmail.com yang valid.');
}
$digits = preg_replace('/\D+/', '', $noHp);
if (str_starts_with($digits, '0')) $digits = '62' . substr($digits, 1);
if (str_starts_with($digits, '8')) $digits = '62' . $digits;
if (!preg_match('/^62\d{8,15}$/', $digits)) {
    exit('Nomor WhatsApp tidak valid. Contoh: 081234567890.');
}

$fields = [
    'nama_lengkap' => $nama,
    'nik' => $nik,
    'no_kk' => trim($_POST['no_kk'] ?? ''),
    'tempat_lahir' => trim($_POST['tempat_lahir'] ?? ''),
    'tanggal_lahir' => ($_POST['tanggal_lahir'] ?? '') ?: null,
    'jenis_kelamin' => $_POST['jenis_kelamin'] ?? 'L',
    'alamat' => trim($_POST['alamat'] ?? ''),
    'no_hp' => trim($_POST['no_hp'] ?? ''),
    'email' => $email,
    'nama_kontak_darurat' => trim($_POST['nama_kontak_darurat'] ?? ''),
    'hp_kontak_darurat' => trim($_POST['hp_kontak_darurat'] ?? ''),
    'paket_id' => ($_POST['paket_id'] ?? '') ?: null,
    'status_pembayaran' => $_POST['status_pembayaran'] ?? 'belum_bayar',
    'status_dokumen' => $_POST['status_dokumen'] ?? 'belum_lengkap',
    'status_keberangkatan' => $_POST['status_keberangkatan'] ?? 'menunggu',
    'catatan' => trim($_POST['catatan'] ?? ''),
];

if ($id) {
    $oldStmt = $pdo->prepare('SELECT email, no_hp FROM jamaah WHERE id = ?');
    $oldStmt->execute([$id]);
    $old = $oldStmt->fetch();
    if (!$old) exit('Data jamaah tidak ditemukan.');

    // Jika email/nomor berubah, verifikasi lama harus diulang.
    $contactChanged = strtolower($old['email']) !== strtolower($email) || preg_replace('/\D+/', '', $old['no_hp']) !== preg_replace('/\D+/', '', $noHp);
    if ($contactChanged) {
        $fields['email_verified_at'] = null;
        $fields['phone_verified_at'] = null;
    }

    $sql = "UPDATE jamaah SET " . implode(' = ?, ', array_keys($fields)) . " = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([...array_values($fields), $id]);
    logActivity($pdo, currentUser()['id'], 'Memperbarui data jamaah: ' . $fields['nama_lengkap']);
    $msg = 'Data jamaah berhasil diperbarui. Verifikasi kontak dapat dilakukan dari halaman edit.';
    header('Location: form.php?id=' . $id . '&success=' . urlencode($msg));
    exit;
}

$noPendaftaran = generateNomor('JM', $pdo, 'jamaah', 'no_pendaftaran');
$fields['no_pendaftaran'] = $noPendaftaran;
$fields['email_verified_at'] = null;
$fields['phone_verified_at'] = null;
$columns = implode(', ', array_keys($fields));
$placeholders = implode(', ', array_fill(0, count($fields), '?'));
$stmt = $pdo->prepare("INSERT INTO jamaah ($columns) VALUES ($placeholders)");
$stmt->execute(array_values($fields));
$newId = (int)$pdo->lastInsertId();
logActivity($pdo, currentUser()['id'], 'Menambahkan jamaah baru: ' . $fields['nama_lengkap']);
header('Location: form.php?id=' . $newId . '&success=' . urlencode("Jamaah berhasil ditambahkan. Silakan verifikasi Gmail dan WhatsApp."));
exit;
