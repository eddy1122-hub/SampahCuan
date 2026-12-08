<?php
require '../config/koneksi.php';
wajib_login('user');

$id_user = $_SESSION['id_user'];

// Proses penukaran poin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id_hadiah = (int) ($_POST['id_hadiah'] ?? 0);

    mysqli_begin_transaction($koneksi);
    try {
        // Kunci baris agar poin & stok tidak bentrok saat diproses bersamaan
        $hadiah = ambil_satu($koneksi, 'SELECT * FROM hadiah WHERE id_hadiah = ? FOR UPDATE', 'i', [$id_hadiah]);
        $user   = ambil_satu($koneksi, 'SELECT poin FROM users WHERE id_user = ? FOR UPDATE', 'i', [$id_user]);

        if (!$hadiah) {
            throw new Exception('Hadiah tidak ditemukan.');
        }
        if ($hadiah['stok'] < 1) {
            throw new Exception('Stok hadiah habis.');
        }
        if ($user['poin'] < $hadiah['poin_dibutuhkan']) {
            throw new Exception('Poin kamu belum cukup untuk hadiah ini.');
        }

        jalankan($koneksi, 'UPDATE users SET poin = poin - ? WHERE id_user = ?', 'ii', [$hadiah['poin_dibutuhkan'], $id_user]);
        jalankan($koneksi, 'UPDATE hadiah SET stok = stok - 1 WHERE id_hadiah = ?', 'i', [$id_hadiah]);
        jalankan($koneksi, 'INSERT INTO penukaran (id_user, id_hadiah, poin_digunakan) VALUES (?, ?, ?)',
            'iii', [$id_user, $id_hadiah, $hadiah['poin_dibutuhkan']]);

        mysqli_commit($koneksi);
        set_pesan('sukses', 'Penukaran "' . $hadiah['nama_hadiah'] . '" berhasil diajukan dan sedang diproses.');
    } catch (Exception $ex) {
        mysqli_rollback($koneksi);
        set_pesan('error', $ex->getMessage());
    }
    redirect('user/hadiah.php');
}

$poin    = poin_user($koneksi, $id_user);
$hadiah  = ambil_semua($koneksi, 'SELECT * FROM hadiah ORDER BY poin_dibutuhkan');
$riwayat = ambil_semua($koneksi,
    'SELECT t.*, h.nama_hadiah, h.jenis FROM penukaran t
     JOIN hadiah h ON h.id_hadiah = t.id_hadiah
     WHERE t.id_user = ? ORDER BY t.tgl_tukar DESC', 'i', [$id_user]);

$judul_halaman = 'Tukar Poin';
require '../includes/header.php';
?>

<h1>Tukar Poin</h1>
<p class="sub">Poin kamu saat ini: <b class="hijau"><?= number_format($poin) ?> poin</b></p>

<div class="grid grid-4">
    <?php foreach ($hadiah as $h): $cukup = $poin >= $h['poin_dibutuhkan']; ?>
        <div class="kartu">
            <div class="gambar-hadiah<?= $h['jenis'] === 'Saldo' ? ' saldo' : '' ?>"><?= $h['jenis'] === 'Saldo' ? '💸' : '🎁' ?></div>
            <?= tag($h['jenis']) ?>
            <h3><?= e($h['nama_hadiah']) ?></h3>
            <p><?= e($h['deskripsi']) ?></p>
            <div class="poin-hadiah"><?= number_format($h['poin_dibutuhkan']) ?> poin</div>
            <small>Stok: <?= (int) $h['stok'] ?></small>
            <form method="post" onsubmit="return confirm(<?= e(json_encode('Tukar ' . $h['poin_dibutuhkan'] . ' poin dengan ' . $h['nama_hadiah'] . '?')) ?>);">
                <?= csrf_field() ?>
                <input type="hidden" name="id_hadiah" value="<?= (int) $h['id_hadiah'] ?>">
                <button type="submit" class="btn btn-penuh" <?= ($cukup && $h['stok'] > 0) ? '' : 'disabled' ?>>
                    <?= $h['stok'] < 1 ? 'Stok Habis' : ($cukup ? 'Tukar' : 'Poin Belum Cukup') ?>
                </button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="judul-bagian">Riwayat Penukaran</h2>
<div class="tabel-wrap">
<table>
    <tr><th>Hadiah</th><th>Jenis</th><th>Poin Digunakan</th><th>Tanggal</th><th>Status</th></tr>
    <?php if (!$riwayat): ?><tr><td colspan="5" class="kosong">Belum ada penukaran.</td></tr><?php endif; ?>
    <?php foreach ($riwayat as $r): ?>
        <tr>
            <td><?= e($r['nama_hadiah']) ?></td>
            <td><?= tag($r['jenis']) ?></td>
            <td><?= number_format($r['poin_digunakan']) ?></td>
            <td><?= tgl($r['tgl_tukar']) ?></td>
            <td><?= badge($r['status']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php require '../includes/footer.php'; ?>
