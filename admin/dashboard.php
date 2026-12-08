<?php
require '../config/koneksi.php';
wajib_login('admin');

$s = ambil_satu($koneksi, "SELECT
    (SELECT COUNT(*) FROM users WHERE role = 'user')                  AS pengguna,
    (SELECT COUNT(*) FROM misi WHERE status = 'aktif')                AS misi_aktif,
    (SELECT COUNT(*) FROM pengerjaan_misi WHERE status = 'menunggu')  AS menunggu,
    (SELECT COUNT(*) FROM pengerjaan_misi WHERE status = 'disetujui') AS disetujui,
    (SELECT COUNT(*) FROM penukaran WHERE status = 'diproses')        AS tukar_diproses,
    (SELECT COALESCE(SUM(poin_diperoleh),0) FROM pengerjaan_misi)     AS poin_dibagikan");

$antrean = ambil_semua($koneksi,
    "SELECT p.id_pengerjaan, p.tgl_kirim, u.nama, m.judul, m.poin FROM pengerjaan_misi p
     JOIN users u ON u.id_user = p.id_user
     JOIN misi m ON m.id_misi = p.id_misi
     WHERE p.status = 'menunggu' ORDER BY p.tgl_kirim LIMIT 5");

$judul_halaman = 'Dashboard Admin';
require '../includes/header.php';
?>

<h1>Dashboard Admin</h1>
<p class="sub">Ringkasan aktivitas SampahCuan.</p>

<div class="grid grid-3">
    <div class="kartu stat stat-utama"><span class="label">Menunggu Verifikasi</span><b><?= (int) $s['menunggu'] ?></b></div>
    <div class="kartu stat"><span class="label">Penukaran Diproses</span><b><?= (int) $s['tukar_diproses'] ?></b></div>
    <div class="kartu stat"><span class="label">Total Pengguna</span><b><?= (int) $s['pengguna'] ?></b></div>
    <div class="kartu stat"><span class="label">Misi Aktif</span><b><?= (int) $s['misi_aktif'] ?></b></div>
    <div class="kartu stat"><span class="label">Misi Disetujui</span><b><?= (int) $s['disetujui'] ?></b></div>
    <div class="kartu stat"><span class="label">Poin Dibagikan</span><b><?= number_format($s['poin_dibagikan']) ?></b></div>
</div>

<h2 class="judul-bagian">Antrean Verifikasi</h2>
<div class="tabel-wrap">
<table>
    <tr><th>Pengguna</th><th>Misi</th><th>Poin</th><th>Dikirim</th><th></th></tr>
    <?php if (!$antrean): ?><tr><td colspan="5" class="kosong">Tidak ada bukti yang menunggu.</td></tr><?php endif; ?>
    <?php foreach ($antrean as $a): ?>
        <tr>
            <td><?= e($a['nama']) ?></td>
            <td><?= e($a['judul']) ?></td>
            <td><?= (int) $a['poin'] ?></td>
            <td><?= tgl($a['tgl_kirim']) ?></td>
            <td><a href="verifikasi.php" class="btn btn-kecil">Periksa</a></td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php require '../includes/footer.php'; ?>
