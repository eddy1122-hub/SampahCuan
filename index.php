<?php
require 'config/koneksi.php';

if (!empty($_SESSION['id_user'])) {
    redirect($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php');
}

$semua_misi = ambil_semua($koneksi, "SELECT * FROM misi WHERE status = 'aktif' ORDER BY poin DESC");
$teratas    = array_slice($semua_misi, 0, 3);
$total      = array_sum(array_column($teratas, 'poin'));
$langkah = [
    ['Pilih misi', 'Memilah, mengumpulkan, atau menyetor sampah.'],
    ['Kerjakan', 'Lakukan di rumah atau di lingkunganmu.'],
    ['Unggah bukti', 'Kirim foto untuk diperiksa admin.'],
    ['Tukar poin', 'Poin bisa ditukar hadiah atau saldo e-wallet.'],
];
$judul_halaman = 'Beranda';
require 'includes/header.php';
?>

<section class="hero">
    <div>
        <span class="lencana">Bank sampah digital</span>
        <h1>Sampahmu,<br>Cuanmu.</h1>
        <p>Selesaikan misi pengelolaan sampah, unggah foto bukti, dan kumpulkan poin
           yang bisa ditukar dengan hadiah atau saldo e-wallet.</p>
        <div class="aksi">
            <a href="register.php" class="btn">Daftar gratis</a>
            <a href="login.php" class="btn btn-garis">Masuk</a>
        </div>
    </div>

    <div class="buku" aria-label="Contoh misi dan poinnya">
        <div class="buku-kepala"><b>Buku tabungan poin</b><small>Misi dengan poin terbesar</small></div>
        <?php foreach ($teratas as $m): ?>
            <div class="buku-baris <?= e(strtolower($m['kategori'])) ?>">
                <span><?= e($m['judul']) ?></span>
                <small><?= e($m['kategori']) ?></small>
                <em>+<?= (int) $m['poin'] ?></em>
            </div>
        <?php endforeach; ?>
        <div class="buku-total"><span>Jika ketiganya selesai</span><em><?= number_format($total) ?> poin</em></div>
    </div>
</section>

<h2 class="judul-bagian">Cara kerja</h2>
<div class="langkah-alur">
    <?php foreach ($langkah as $i => [$judul, $isi]): ?>
        <div>
            <div class="nomor"><?= $i + 1 ?></div>
            <h3><?= $judul ?></h3>
            <p><?= $isi ?></p>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="judul-bagian">Misi yang tersedia</h2>
<div class="grid grid-3">
    <?php foreach ($semua_misi as $m): ?>
        <div class="kartu">
            <?= tag($m['kategori']) ?>
            <h3><?= e($m['judul']) ?></h3>
            <p><?= e($m['deskripsi']) ?></p>
            <div class="poin-besar">+<?= (int) $m['poin'] ?> poin</div>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>
