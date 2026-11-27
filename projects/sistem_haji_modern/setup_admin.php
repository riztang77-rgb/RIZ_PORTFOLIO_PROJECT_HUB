<?php
/**
 * JALANKAN FILE INI SATU KALI LEWAT BROWSER setelah import database.sql
 * Contoh: http://localhost/sistem-haji-modern/setup_admin.php
 *
 * File ini akan membuat password yang benar (hash bcrypt asli dari server kamu)
 * untuk 4 akun default: admin, finance, staff, pimpinan — semua dengan password "haji123".
 *
 * SETELAH BERHASIL, HAPUS FILE INI dari server untuk keamanan.
 */
require_once __DIR__ . '/config/database.php';

$defaultPassword = 'haji123';
$hash = password_hash($defaultPassword, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username IN ('admin','finance','staff','pimpinan')");
$stmt->execute([$hash]);

echo "<div style='font-family:sans-serif;max-width:520px;margin:60px auto;padding:24px;border:1px solid #ddd;border-radius:12px;background:#f4f7f5'>";
echo "<h2 style='color:#0a3d2c'>✅ Setup berhasil!</h2>";
echo "<p>Password untuk akun <b>admin, finance, staff, pimpinan</b> sudah diset ke:</p>";
echo "<p style='font-size:20px;font-weight:bold;color:#137a52'>haji123</p>";
echo "<p style='color:#e0523c;font-weight:600'>⚠️ Sekarang hapus file setup_admin.php ini dari server kamu.</p>";
echo "<p><a href='login.php' style='color:#0a3d2c;font-weight:600'>→ Lanjut ke halaman Login</a></p>";
echo "</div>";
