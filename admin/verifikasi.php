<?php
require '../config/koneksi.php';
wajib_login('admin');

// Proses setujui / tolak
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id      = (int) ($_POST['id_pengerjaan'] ?? 0);
    $aksi    = $_POST['aksi'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    mysqli_begin_transaction($koneksi);
    try {
        $p = ambil_satu($koneksi,
            "SELECT p.*, m.poin FROM pengerjaan_misi p JOIN misi m ON m.id_misi = p.id_misi
             WHERE p.id_pengerjaan = ? AND p.status = 'menunggu' FOR UPDATE", 'i', [$id]);
        if (!$p) {
            throw new Exception('Data tidak ditemukan atau sudah diverifikasi.');
        }

        if ($aksi === 'setujui') {
            jalankan($koneksi,
                "UPDATE pengerjaan_misi SET status = 'disetujui', poin_diperoleh = ?, catatan_admin = ?, tgl_verifikasi = NOW()
                 WHERE id_pengerjaan = ?", 'isi', [$p['poin'], $catatan, $id]);
            jalankan($koneksi, 'UPDATE users SET poin = poin + ? WHERE id_user = ?', 'ii', [$p['poin'], $p['id_user']]);
            $pesan = 'Misi disetujui. ' . $p['poin'] . ' poin ditambahkan ke pengguna.';
        } elseif ($aksi === 'tolak') {
            if ($catatan === '') {
                throw new Exception('Isi alasan penolakan agar pengguna tahu kesalahannya.');
            }
            jalankan($koneksi,
                "UPDATE pengerjaan_misi SET status = 'ditolak', catatan_admin = ?, tgl_verifikasi = NOW()
                 WHERE id_pengerjaan = ?", 'si', [$catatan, $id]);
            $pesan = 'Bukti misi ditolak.';
        } else {
            throw new Exception('Aksi tidak dikenal.');
        }

        mysqli_commit($koneksi);
        set_pesan('sukses', $pesan);
    } catch (Exception $ex) {
        mysqli_rollback($koneksi);
        set_pesan('error', $ex->getMessage());
    }
    redirect('admin/verifikasi.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
}

$status = $_GET['status'] ?? 'menunggu';
if (!in_array($status, ['menunggu', 'disetujui', 'ditolak'])) {
    $status = 'menunggu';
}

$data = ambil_semua($koneksi,
    "SELECT p.*, u.nama, u.email, m.judul, m.kategori, m.poin FROM pengerjaan_misi p
     JOIN users u ON u.id_user = p.id_user
     JOIN misi m ON m.id_misi = p.id_misi
     WHERE p.status = ? ORDER BY p.tgl_kirim " . ($status === 'menunggu' ? 'ASC' : 'DESC'), 's', [$status]);

$judul_halaman = 'Verifikasi Misi';
require '../includes/header.php';
?>

<h1>Verifikasi Bukti Misi</h1>
<p class="sub">Periksa foto bukti, lalu setujui atau tolak.</p>

<div class="filter">
    <?php foreach (['menunggu', 'disetujui', 'ditolak'] as $st): ?>
        <a href="?status=<?= $st ?>" class="<?= $status === $st ? 'aktif' : '' ?>"><?= ucfirst($st) ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$data): ?><p class="kosong kartu">Tidak ada data dengan status "<?= e($status) ?>".</p><?php endif; ?>

<div class="grid grid-2">
<?php foreach ($data as $d): ?>
    <div class="kartu verifikasi">
        <a href="<?= BASE_URL ?>/uploads/<?= e($d['bukti_foto']) ?>" target="_blank">
            <img src="<?= BASE_URL ?>/uploads/<?= e($d['bukti_foto']) ?>" alt="Bukti misi" class="foto-bukti">
        </a>
        <div>
            <?= tag($d['kategori']) ?> <?= badge($d['status']) ?>
            <h3><?= e($d['judul']) ?></h3>
            <p><b><?= e($d['nama']) ?></b> &middot; <?= e($d['email']) ?><br>
               <small>Dikirim <?= tgl($d['tgl_kirim']) ?></small></p>
            <p><i><?= e($d['keterangan'] ?: 'Tanpa keterangan') ?></i></p>
            <p>Poin misi: <b>+<?= (int) $d['poin'] ?></b></p>

            <?php if ($d['status'] === 'menunggu'): ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_pengerjaan" value="<?= (int) $d['id_pengerjaan'] ?>">
                    <input type="text" name="catatan" placeholder="Catatan (wajib jika ditolak)">
                    <div class="aksi">
                        <button name="aksi" value="setujui" class="btn">✔ Setujui</button>
                        <button name="aksi" value="tolak" class="btn btn-merah">✖ Tolak</button>
                    </div>
                </form>
            <?php else: ?>
                <p>Catatan admin: <?= e($d['catatan_admin'] ?: '-') ?><br>
                   <small>Diverifikasi <?= tgl($d['tgl_verifikasi']) ?></small></p>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php require '../includes/footer.php'; ?>
