<?php
require '../config/koneksi.php';
wajib_login('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id   = (int) ($_POST['id_penukaran'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    mysqli_begin_transaction($koneksi);
    try {
        $t = ambil_satu($koneksi, "SELECT * FROM penukaran WHERE id_penukaran = ? AND status = 'diproses' FOR UPDATE", 'i', [$id]);
        if (!$t) {
            throw new Exception('Data penukaran tidak ditemukan atau sudah diproses.');
        }

        if ($aksi === 'selesai') {
            jalankan($koneksi, "UPDATE penukaran SET status = 'selesai' WHERE id_penukaran = ?", 'i', [$id]);
            $pesan = 'Penukaran ditandai selesai.';
        } elseif ($aksi === 'tolak') {
            // Kembalikan poin pengguna dan stok hadiah
            jalankan($koneksi, "UPDATE penukaran SET status = 'ditolak' WHERE id_penukaran = ?", 'i', [$id]);
            jalankan($koneksi, 'UPDATE users SET poin = poin + ? WHERE id_user = ?', 'ii', [$t['poin_digunakan'], $t['id_user']]);
            jalankan($koneksi, 'UPDATE hadiah SET stok = stok + 1 WHERE id_hadiah = ?', 'i', [$t['id_hadiah']]);
            $pesan = 'Penukaran ditolak. Poin dikembalikan ke pengguna.';
        } else {
            throw new Exception('Aksi tidak dikenal.');
        }

        mysqli_commit($koneksi);
        set_pesan('sukses', $pesan);
    } catch (Exception $ex) {
        mysqli_rollback($koneksi);
        set_pesan('error', $ex->getMessage());
    }
    redirect('admin/penukaran.php');
}

$data = ambil_semua($koneksi,
    "SELECT t.*, u.nama, u.no_hp, h.nama_hadiah, h.jenis FROM penukaran t
     JOIN users u ON u.id_user = t.id_user
     JOIN hadiah h ON h.id_hadiah = t.id_hadiah
     ORDER BY t.status = 'diproses' DESC, t.tgl_tukar DESC");

$judul_halaman = 'Kelola Penukaran';
require '../includes/header.php';
?>

<h1>Penukaran Poin</h1>
<p class="sub">Kirim hadiah / saldo ke pengguna, lalu tandai selesai.</p>

<div class="tabel-wrap">
<table>
    <tr><th>Pengguna</th><th>No. HP</th><th>Hadiah</th><th>Poin</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
    <?php if (!$data): ?><tr><td colspan="7" class="kosong">Belum ada penukaran.</td></tr><?php endif; ?>
    <?php foreach ($data as $d): ?>
        <tr>
            <td><?= e($d['nama']) ?></td>
            <td><?= e($d['no_hp'] ?: '-') ?></td>
            <td><?= e($d['nama_hadiah']) ?><br><?= tag($d['jenis']) ?></td>
            <td><?= number_format($d['poin_digunakan']) ?></td>
            <td><?= tgl($d['tgl_tukar']) ?></td>
            <td><?= badge($d['status']) ?></td>
            <td class="aksi-tabel">
                <?php if ($d['status'] === 'diproses'): ?>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_penukaran" value="<?= (int) $d['id_penukaran'] ?>">
                        <button name="aksi" value="selesai" class="btn btn-kecil">Selesai</button>
                        <button name="aksi" value="tolak" class="btn btn-kecil btn-merah"
                                onclick="return confirm('Tolak penukaran dan kembalikan poin?');">Tolak</button>
                    </form>
                <?php else: ?>-<?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php require '../includes/footer.php'; ?>
