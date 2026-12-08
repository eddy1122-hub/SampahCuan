<?php
require '../config/koneksi.php';
wajib_login('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int) ($_POST['id_hadiah'] ?? 0);

    if ($aksi === 'hapus') {
        jalankan($koneksi, 'DELETE FROM hadiah WHERE id_hadiah = ?', 'i', [$id]);
        set_pesan('sukses', 'Hadiah berhasil dihapus.');
        redirect('admin/hadiah.php');
    }

    $nama      = trim($_POST['nama_hadiah'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $jenis     = ($_POST['jenis'] ?? '') === 'Saldo' ? 'Saldo' : 'Barang';
    $poin      = (int) ($_POST['poin_dibutuhkan'] ?? 0);
    $stok      = max(0, (int) ($_POST['stok'] ?? 0));

    if ($nama === '' || $poin < 1) {
        set_pesan('error', 'Nama hadiah dan poin wajib diisi.');
        redirect('admin/hadiah.php' . ($id ? '?edit=' . $id : ''));
    }

    if ($id) {
        jalankan($koneksi, 'UPDATE hadiah SET nama_hadiah=?, deskripsi=?, jenis=?, poin_dibutuhkan=?, stok=? WHERE id_hadiah=?',
            'sssiii', [$nama, $deskripsi, $jenis, $poin, $stok, $id]);
        set_pesan('sukses', 'Hadiah berhasil diperbarui.');
    } else {
        jalankan($koneksi, 'INSERT INTO hadiah (nama_hadiah, deskripsi, jenis, poin_dibutuhkan, stok) VALUES (?, ?, ?, ?, ?)',
            'sssii', [$nama, $deskripsi, $jenis, $poin, $stok]);
        set_pesan('sukses', 'Hadiah baru berhasil ditambahkan.');
    }
    redirect('admin/hadiah.php');
}

$edit = ['id_hadiah' => 0, 'nama_hadiah' => '', 'deskripsi' => '', 'jenis' => 'Barang', 'poin_dibutuhkan' => '', 'stok' => ''];
if (isset($_GET['edit'])) {
    $edit = ambil_satu($koneksi, 'SELECT * FROM hadiah WHERE id_hadiah = ?', 'i', [(int) $_GET['edit']]) ?: $edit;
}
$daftar = ambil_semua($koneksi, 'SELECT * FROM hadiah ORDER BY poin_dibutuhkan');

$judul_halaman = 'Kelola Hadiah';
require '../includes/header.php';
?>

<h1>Kelola Hadiah</h1>

<div class="dua-kolom kiri-kecil">
    <div class="kartu">
        <h3><?= $edit['id_hadiah'] ? 'Ubah Hadiah' : 'Tambah Hadiah' ?></h3>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_hadiah" value="<?= (int) $edit['id_hadiah'] ?>">
            <label>Nama Hadiah</label>
            <input type="text" name="nama_hadiah" value="<?= e($edit['nama_hadiah']) ?>" required>
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3"><?= e($edit['deskripsi']) ?></textarea>
            <label>Jenis</label>
            <select name="jenis">
                <option <?= $edit['jenis'] === 'Barang' ? 'selected' : '' ?>>Barang</option>
                <option <?= $edit['jenis'] === 'Saldo' ? 'selected' : '' ?>>Saldo</option>
            </select>
            <label>Poin Dibutuhkan</label>
            <input type="number" name="poin_dibutuhkan" min="1" value="<?= e($edit['poin_dibutuhkan']) ?>" required>
            <label>Stok</label>
            <input type="number" name="stok" min="0" value="<?= e($edit['stok']) ?>" required>
            <button type="submit" class="btn btn-penuh">Simpan</button>
            <?php if ($edit['id_hadiah']): ?><a href="hadiah.php" class="btn btn-garis btn-penuh">Batal</a><?php endif; ?>
        </form>
    </div>

    <div class="tabel-wrap">
    <table>
        <tr><th>Nama Hadiah</th><th>Jenis</th><th>Poin</th><th>Stok</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $h): ?>
            <tr>
                <td><b><?= e($h['nama_hadiah']) ?></b><br><small><?= e($h['deskripsi']) ?></small></td>
                <td><?= tag($h['jenis']) ?></td>
                <td><?= number_format($h['poin_dibutuhkan']) ?></td>
                <td><?= (int) $h['stok'] ?></td>
                <td class="aksi-tabel">
                    <a href="?edit=<?= (int) $h['id_hadiah'] ?>" class="btn btn-kecil">Ubah</a>
                    <form method="post" onsubmit="return confirm('Hapus hadiah ini?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_hadiah" value="<?= (int) $h['id_hadiah'] ?>">
                        <button name="aksi" value="hapus" class="btn btn-kecil btn-merah">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
