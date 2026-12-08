<?php
require '../config/koneksi.php';
wajib_login('user');

$id_user = $_SESSION['id_user'];
$poin    = poin_user($koneksi, $id_user);

$statistik = ambil_satu($koneksi,
    "SELECT
        SUM(status = 'disetujui') AS disetujui,
        SUM(status = 'menunggu')  AS menunggu,
        SUM(status = 'ditolak')   AS ditolak,
        COALESCE(SUM(poin_diperoleh), 0) AS total_poin
     FROM pengerjaan_misi WHERE id_user = ?", 'i', [$id_user]);

$terbaru = ambil_semua($koneksi,
    "SELECT p.*, m.judul FROM pengerjaan_misi p
     JOIN misi m ON m.id_misi = p.id_misi
     WHERE p.id_user = ? ORDER BY p.tgl_kirim DESC LIMIT 5", 'i', [$id_user]);

$judul_halaman = 'Dashboard';
require '../includes/header.php';
?>

<h1>Halo, <?= e($_SESSION['nama']) ?> 👋</h1>
<p class="sub">Terus selesaikan misi dan kumpulkan poinmu.</p>

<div class="grid grid-4">
    <div class="kartu stat stat-utama"><span class="label">Poin Saat Ini</span><b><?= number_format($poin) ?></b></div>
    <div class="kartu stat"><span class="label">Misi Disetujui</span><b><?= (int) $statistik['disetujui'] ?></b></div>
    <div class="kartu stat"><span class="label">Menunggu Verifikasi</span><b><?= (int) $statistik['menunggu'] ?></b></div>
    <div class="kartu stat"><span class="label">Total Poin Diperoleh</span><b><?= number_format($statistik['total_poin']) ?></b></div>
</div>

<div class="aksi">
    <a href="misi.php" class="btn">Cari Misi</a>
    <a href="hadiah.php" class="btn btn-garis">Tukar Poin</a>
</div>

<h2 class="judul-bagian">Aktivitas Terakhir</h2>
<div class="tabel-wrap">
<table>
    <tr><th>Misi</th><th>Tanggal Kirim</th><th>Status</th><th>Poin</th></tr>
    <?php if (!$terbaru): ?>
        <tr><td colspan="4" class="kosong">Belum ada misi yang dikerjakan.</td></tr>
    <?php endif; ?>
    <?php foreach ($terbaru as $t): ?>
        <tr>
            <td><?= e($t['judul']) ?></td>
            <td><?= tgl($t['tgl_kirim']) ?></td>
            <td><?= badge($t['status']) ?></td>
            <td><?= $t['status'] === 'disetujui' ? '+' . (int) $t['poin_diperoleh'] : '-' ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php require '../includes/footer.php'; ?>
