<?php
// =====================================================
// Koneksi ke database MySQL
// Host, user, password, dan nama database diatur di config/database.php
// (salinan dari config/database.example.php)
// =====================================================
if (!file_exists(__DIR__ . '/database.php')) {
    die('File config/database.php belum ada. Salin config/database.example.php menjadi config/database.php lalu isi data database Anda.');
}
require __DIR__ . '/database.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal: ' . $e->getMessage() .
        '<br>Pastikan MySQL aktif dan file database/sampahcuan.sql sudah di-import.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Alamat dasar aplikasi, dihitung otomatis (contoh: /sampahcuan)
$app_root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$doc_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? $app_root));
define('BASE_URL', rtrim(substr($app_root, strlen($doc_root)), '/'));

require_once __DIR__ . '/../includes/fungsi.php';
