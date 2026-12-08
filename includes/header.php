<?php
// Header + menu navigasi. Variabel $judul_halaman diisi di tiap halaman.
$halaman_aktif = basename($_SERVER['PHP_SELF']);
$login = !empty($_SESSION['id_user']);
$role  = $_SESSION['role'] ?? '';

function menu($href, $label, $file)
{
    global $halaman_aktif;
    $aktif = ($halaman_aktif === $file || ($file === 'misi.php' && $halaman_aktif === 'kerjakan.php')) ? ' class="aktif"' : '';
    echo '<a href="' . BASE_URL . '/' . $href . '"' . $aktif . '>' . $label . '</a>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman ?? 'SampahCuan') ?> - SampahCuan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="container nav-isi">
        <a href="<?= BASE_URL ?>/<?= !$login ? 'index.php' : ($role === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php') ?>" class="logo"><?= logo_svg(34) ?><span>SampahCuan</span></a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-burger">☰</label>
        <nav class="nav-menu">
            <?php if (!$login): ?>
                <?php menu('index.php', 'Beranda', 'index.php'); ?>
                <?php menu('login.php', 'Masuk', 'login.php'); ?>
                <a href="<?= BASE_URL ?>/register.php" class="btn btn-kecil">Daftar</a>
            <?php elseif ($role === 'admin'): ?>
                <?php menu('admin/dashboard.php', 'Dashboard', 'dashboard.php'); ?>
                <?php menu('admin/verifikasi.php', 'Verifikasi', 'verifikasi.php'); ?>
                <?php menu('admin/misi.php', 'Misi', 'misi.php'); ?>
                <?php menu('admin/hadiah.php', 'Hadiah', 'hadiah.php'); ?>
                <?php menu('admin/penukaran.php', 'Penukaran', 'penukaran.php'); ?>
                <?php menu('admin/pengguna.php', 'Pengguna', 'pengguna.php'); ?>
                <span class="label-admin">Admin</span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-kecil btn-garis">Keluar</a>
            <?php else: ?>
                <?php menu('user/dashboard.php', 'Dashboard', 'dashboard.php'); ?>
                <?php menu('user/misi.php', 'Misi', 'misi.php'); ?>
                <?php menu('user/riwayat.php', 'Riwayat Misi', 'riwayat.php'); ?>
                <?php menu('user/hadiah.php', 'Tukar Poin', 'hadiah.php'); ?>
                <span class="poin-nav"><?= number_format(poin_user($koneksi, $_SESSION['id_user'])) ?> poin</span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-kecil btn-garis">Keluar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container konten">
<?php tampil_pesan(); ?>
