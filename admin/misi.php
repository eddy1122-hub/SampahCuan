<?php
require '../config/koneksi.php';
wajib_login('admin');

$kategori_list = ['Memilah', 'Mengumpulkan', 'Menyetor'];

// Simpan (tambah / ubah) dan hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int) ($_POST['id_misi'] ?? 0);

    if ($aksi === 'hapus') {
        jalankan($koneksi, 'DELETE FROM misi WHERE id_misi = ?', 'i', [$id]);
        set_pesan('sukses', 'Misi berhasil dihapus.');
        redirect('admin/misi.php');
    }

    $judul     = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $kategori  = $_POST['kategori'] ?? '';
    $poin      = (int) ($_POST['poin'] ?? 0);
    $status    = ($_POST['status'] ?? '') === 'nonaktif' ? 'nonaktif' : 'aktif';

    if ($judul === '' || $deskripsi === '' || !in_array($kategori, $kategori_list) || $poin < 1) {
        set_pesan('error', 'Lengkapi semua data misi. Poin minimal 1.');
        redirect('admin/misi.php' . ($id ? '?edit=' . $id : ''));
    }

    if ($id) {
        jalankan($koneksi, 'UPDATE misi SET judul=?, deskripsi=?, kategori=?, poin=?, status=? WHERE id_misi=?',
            'sssisi', [$judul, $deskripsi, $kategori, $poin, $status, $id]);
        set_pesan('sukses', 'Misi berhasil diperbarui.');
    } else {
        jalankan($koneksi, 'INSERT INTO misi (judul, deskripsi, kategori, poin, status) VALUES (?, ?, ?, ?, ?)',
            'sssis', [$judul, $deskripsi, $kategori, $poin, $status]);
        set_pesan('sukses', 'Misi baru berhasil ditambahkan.');
    }
    redirect('admin/misi.php');
}

// Data untuk form edit
$edit = ['id_misi' => 0, 'judul' => '', 'deskripsi' => '', 'kategori' => '', 'poin' => '', 'status' => 'aktif'];
if (isset($_GET['edit'])) {
    $edit = ambil_satu($koneksi, 'SELECT * FROM misi WHERE id_misi = ?', 'i', [(int) $_GET['edit']]) ?: $edit;
}

$daftar = ambil_semua($koneksi,
    "SELECT m.*, (SELECT COUNT(*) FROM pengerjaan_misi p WHERE p.id_misi = m.id_misi) AS jumlah_dikerjakan
     FROM misi m ORDER BY m.id_misi DESC");

$judul_halaman = 'Kelola Misi';
require '../includes/header.php';
?>

<h1>Kelola Misi</h1>

<div class="dua-kolom kiri-kecil">
    <div class="kartu">
        <h3><?= $edit['id_misi'] ? 'Ubah Misi' : 'Tambah Misi' ?></h3>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_misi" value="<?= (int) $edit['id_misi'] ?>">
            <label>Judul Misi</label>
            <input type="text" name="judul" value="<?= e($edit['judul']) ?>" required>
            <label>Deskripsi / Ketentuan</label>
            <textarea name="deskripsi" rows="4" required><?= e($edit['deskripsi']) ?></textarea>
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- pilih --</option>
                <?php foreach ($kategori_list as $k): ?>
                    <option <?= $edit['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
            </select>
            <label>Poin Hadiah</label>
            <input type="number" name="poin" min="1" value="<?= e($edit['poin']) ?>" required>
            <label>Status</label>
            <select name="status">
                <option value="aktif" <?= $edit['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $edit['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-penuh">Simpan</button>
            <?php if ($edit['id_misi']): ?><a href="misi.php" class="btn btn-garis btn-penuh">Batal</a><?php endif; ?>
        </form>
    </div>

    <div class="tabel-wrap">
    <table>
        <tr><th>Judul</th><th>Kategori</th><th>Poin</th><th>Status</th><th>Dikerjakan</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $m): ?>
            <tr>
                <td><?= e($m['judul']) ?></td>
                <td><?= tag($m['kategori']) ?></td>
                <td><?= (int) $m['poin'] ?></td>
                <td><?= badge($m['status']) ?></td>
                <td><?= (int) $m['jumlah_dikerjakan'] ?>x</td>
                <td class="aksi-tabel">
                    <a href="?edit=<?= (int) $m['id_misi'] ?>" class="btn btn-kecil">Ubah</a>
                    <form method="post" onsubmit="return confirm('Hapus misi ini? Riwayat pengerjaannya juga ikut terhapus.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_misi" value="<?= (int) $m['id_misi'] ?>">
                        <button name="aksi" value="hapus" class="btn btn-kecil btn-merah">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
