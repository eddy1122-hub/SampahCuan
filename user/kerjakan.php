<?php
require '../config/koneksi.php';
wajib_login('user');

$id_user = $_SESSION['id_user'];
$id_misi = (int) ($_GET['id'] ?? 0);

$misi = ambil_satu($koneksi, "SELECT * FROM misi WHERE id_misi = ? AND status = 'aktif'", 'i', [$id_misi]);
if (!$misi) {
    set_pesan('error', 'Misi tidak ditemukan.');
    redirect('user/misi.php');
}

// Cegah kirim ulang saat bukti sebelumnya masih diverifikasi
$masih_menunggu = ambil_satu($koneksi,
    "SELECT id_pengerjaan FROM pengerjaan_misi WHERE id_user = ? AND id_misi = ? AND status = 'menunggu'",
    'ii', [$id_user, $id_misi]);
if ($masih_menunggu) {
    set_pesan('error', 'Bukti misi ini masih menunggu verifikasi admin.');
    redirect('user/misi.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $keterangan = trim($_POST['keterangan'] ?? '');
    $file = $_FILES['bukti'] ?? null;

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Foto bukti wajib diunggah.';
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $error = 'Ukuran foto maksimal 2 MB.';
    } else {
        // Validasi berdasarkan isi file, bukan hanya nama file
        $info = @getimagesize($file['tmp_name']);
        $ekstensi_valid = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

        if (!$info || !isset($ekstensi_valid[$info[2]])) {
            $error = 'File harus berupa gambar JPG, PNG, atau WEBP.';
        } else {
            $nama_file = 'bukti_' . $id_user . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi_valid[$info[2]];
            if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $nama_file)) {
                jalankan($koneksi,
                    'INSERT INTO pengerjaan_misi (id_user, id_misi, bukti_foto, keterangan) VALUES (?, ?, ?, ?)',
                    'iiss', [$id_user, $id_misi, $nama_file, $keterangan]);
                set_pesan('sukses', 'Bukti berhasil dikirim. Tunggu verifikasi admin ya!');
                redirect('user/riwayat.php');
            } else {
                $error = 'Gagal menyimpan file. Periksa izin folder uploads/.';
            }
        }
    }
}

$judul_halaman = 'Kerjakan Misi';
require '../includes/header.php';
?>

<a href="misi.php" class="kembali">← Kembali ke daftar misi</a>

<div class="dua-kolom">
    <div class="kartu">
        <?= tag($misi['kategori']) ?>
        <h2><?= e($misi['judul']) ?></h2>
        <p><?= nl2br(e($misi['deskripsi'])) ?></p>
        <div class="poin-besar">+<?= (int) $misi['poin'] ?> poin</div>
    </div>

    <div class="kartu">
        <h3>Unggah Bukti Misi</h3>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <label>Foto Bukti (JPG/PNG/WEBP, maks. 2 MB)</label>
            <label class="unggah">
                <input type="file" name="bukti" accept="image/jpeg,image/png,image/webp" required onchange="pratinjau(this)">
                <span id="pv">Pilih foto bukti</span>
            </label>
            <label>Keterangan (opsional)</label>
            <textarea name="keterangan" rows="4" placeholder="Contoh: 1,2 kg botol plastik dari rumah"><?= e($_POST['keterangan'] ?? '') ?></textarea>
            <button type="submit" class="btn btn-penuh">Kirim Bukti</button>
        </form>
        <script>
        // Tampilkan pratinjau foto sebelum dikirim
        function pratinjau(el) {
            const f = el.files[0], pv = document.getElementById('pv');
            if (!f) return;
            const img = document.createElement('img');
            img.src = URL.createObjectURL(f);
            pv.textContent = '';
            pv.append(img, f.name);
        }
        </script>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
