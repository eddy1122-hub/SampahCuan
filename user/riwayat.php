<?php
require '../config/koneksi.php';
wajib_login('user');

$riwayat = ambil_semua($koneksi,
    "SELECT p.*, m.judul, m.kategori FROM pengerjaan_misi p
     JOIN misi m ON m.id_misi = p.id_misi
     WHERE p.id_user = ? ORDER BY p.tgl_kirim DESC", 'i', [$_SESSION['id_user']]);

$judul_halaman = 'Riwayat Misi';
require '../includes/header.php';
?>

<h1>Riwayat Misi</h1>
<p class="sub">Semua bukti misi yang pernah kamu kirim beserta status verifikasinya.</p>

<div class="tabel-wrap">
<table>
    <tr><th>Bukti</th><th>Misi</th><th>Tanggal Kirim</th><th>Status</th><th>Catatan Admin</th><th>Poin</th></tr>
    <?php if (!$riwayat): ?>
        <tr><td colspan="6" class="kosong">Belum ada riwayat. <a href="misi.php">Mulai misi pertamamu!</a></td></tr>
    <?php endif; ?>
    <?php foreach ($riwayat as $r): ?>
        <tr>
            <td><a href="<?= BASE_URL ?>/uploads/<?= e($r['bukti_foto']) ?>" target="_blank">
                <img src="<?= BASE_URL ?>/uploads/<?= e($r['bukti_foto']) ?>" class="thumb" alt="bukti"></a></td>
            <td><b><?= e($r['judul']) ?></b><br><small><?= e($r['kategori']) ?></small></td>
            <td><?= tgl($r['tgl_kirim']) ?></td>
            <td><?= badge($r['status']) ?></td>
            <td><?= e($r['catatan_admin'] ?: '-') ?></td>
            <td><?= $r['status'] === 'disetujui' ? '+' . (int) $r['poin_diperoleh'] : '-' ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php require '../includes/footer.php'; ?>
