<?php
require '../config/koneksi.php';
wajib_login('admin');

$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT u.*,
            (SELECT COUNT(*) FROM pengerjaan_misi p WHERE p.id_user = u.id_user AND p.status = 'disetujui') AS misi_selesai,
            (SELECT COUNT(*) FROM penukaran t WHERE t.id_user = u.id_user) AS jumlah_tukar
        FROM users u WHERE u.role = 'user'";
$tipe = '';
$params = [];
if ($cari !== '') {
    $sql .= ' AND (u.nama LIKE ? OR u.email LIKE ?)';
    $tipe = 'ss';
    $params = ["%$cari%", "%$cari%"];
}
$sql .= ' ORDER BY u.poin DESC';
$pengguna = ambil_semua($koneksi, $sql, $tipe, $params);

$judul_halaman = 'Data Pengguna';
require '../includes/header.php';
?>

<h1>Data Pengguna</h1>

<form method="get" class="form-cari">
    <input type="text" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama atau email...">
    <button class="btn">Cari</button>
</form>

<div class="tabel-wrap">
<table>
    <tr><th>#</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Poin</th><th>Misi Selesai</th><th>Penukaran</th><th>Bergabung</th></tr>
    <?php if (!$pengguna): ?><tr><td colspan="8" class="kosong">Pengguna tidak ditemukan.</td></tr><?php endif; ?>
    <?php foreach ($pengguna as $i => $u): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($u['nama']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['no_hp'] ?: '-') ?></td>
            <td><b><?= number_format($u['poin']) ?></b></td>
            <td><?= (int) $u['misi_selesai'] ?></td>
            <td><?= (int) $u['jumlah_tukar'] ?></td>
            <td><?= tgl($u['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php require '../includes/footer.php'; ?>
