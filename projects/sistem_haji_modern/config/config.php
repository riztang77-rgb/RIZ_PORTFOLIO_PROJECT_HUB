<?php
/**
 * Bootstrap utama - include file ini di paling atas setiap halaman
 * BASE_URL otomatis terdeteksi, tapi bisa diubah manual jika perlu.
 */

// Auto-detect base URL berdasarkan lokasi folder project di server
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
// Naik satu level jika file berada di dalam subfolder (jamaah/, keuangan/, dll)
$knownSub = ['jamaah','keuangan','laporan','paket','jadwal','dokumen','api'];
$parts = explode('/', trim($scriptDir, '/'));
if (!empty($parts) && in_array(end($parts), $knownSub)) {
    array_pop($parts);
}
$basePath = '/' . implode('/', $parts);
$basePath = rtrim($basePath, '/') . '/';
if ($basePath === '//') $basePath = '/';
define('BASE_URL', $basePath);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
