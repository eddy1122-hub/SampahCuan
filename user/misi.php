<?php
require '../config/koneksi.php';
wajib_login('user');

$id_user  = $_SESSION['id_user'];
$kategori = $_GET['kategori'] ?? '';

$sql = "SELECT m.*,
            (SELECT COUNT(*) FROM pengerjaan_misi p
             WHERE p.id_misi = m.id_misi AND p.id_user = ? AND p.status = 'menunggu') AS sedang_diverifikasi
        FROM misi m WHERE m.status = 'aktif'";
$tipe = 'i';
$params = [$id_user];
if (in_array($kategori, ['Memilah', 'Mengumpulkan', 'Menyetor'])) {
    $sql .= ' AND m.kategori = ?';
    $tipe .= 's';
    $params[] = $kategori;
}
$sql .= ' ORDER BY m.kategori, m.poin';
$daftar_misi = ambil_semua($koneksi, $sql, $tipe, $params);

$judul_halaman = 'Daftar Misi';
require '../includes/header.php';
?>

<h1>Daftar Misi</h1>
<p class="sub">Pilih misi, kerjakan, lalu unggah bukti untuk mendapatkan poin.</p>

<div class="filter">
    <a href="misi.php" class="<?= $kategori === '' ? 'aktif' : '' ?>">Semua</a>
    <?php foreach (['Memilah', 'Mengumpulkan', 'Menyetor'] as $k): ?>
        <a href="?kategori=<?= $k ?>" class="<?= $kategori === $k ? 'aktif' : '' ?>"><?= $k ?></a>
    <?php endforeach; ?>
</div>

<div class="grid grid-3">
    <?php if (!$daftar_misi): ?><p class="kosong">Belum ada misi pada kategori ini.</p><?php endif; ?>
    <?php foreach ($daftar_misi as $m): ?>
        <div class="kartu">
            <?= tag($m['kategori']) ?>
            <h3><?= e($m['judul']) ?></h3>
            <p><?= e($m['deskripsi']) ?></p>
            <div class="poin-besar">+<?= (int) $m['poin'] ?> poin</div>
            <?php if ($m['sedang_diverifikasi']): ?>
                <button class="btn btn-penuh" disabled>Menunggu Verifikasi</button>
            <?php else: ?>
                <a href="kerjakan.php?id=<?= (int) $m['id_misi'] ?>" class="btn btn-penuh">Kerjakan Misi</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php require '../includes/footer.php'; ?>
