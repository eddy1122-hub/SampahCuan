<?php
require 'config/koneksi.php';

$data = ['nama' => '', 'email' => '', 'no_hp' => ''];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $data['nama']  = trim($_POST['nama'] ?? '');
    $data['email'] = trim($_POST['email'] ?? '');
    $data['no_hp'] = trim($_POST['no_hp'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($data['nama'] === '' || $data['email'] === '' || $password === '') {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (ambil_satu($koneksi, 'SELECT id_user FROM users WHERE email = ?', 's', [$data['email']])) {
        $error = 'Email sudah terdaftar.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        jalankan($koneksi,
            "INSERT INTO users (nama, email, password, no_hp, role) VALUES (?, ?, ?, ?, 'user')",
            'ssss', [$data['nama'], $data['email'], $hash, $data['no_hp']]);
        set_pesan('sukses', 'Pendaftaran berhasil. Silakan login.');
        redirect('login.php');
    }
}

$judul_halaman = 'Daftar';
require 'includes/header.php';
?>

<div class="form-box">
    <div class="maskot"><?= logo_svg(48) ?></div>
    <h2>Buat Akun Baru</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= e($data['nama']) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= e($data['email']) ?>" required>
        <label>No. HP (untuk penukaran saldo e-wallet)</label>
        <input type="text" name="no_hp" value="<?= e($data['no_hp']) ?>">
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Ulangi Password</label>
        <input type="password" name="password2" required>
        <button type="submit" class="btn btn-penuh">Daftar</button>
    </form>
    <p class="teks-kecil">Sudah punya akun? <a href="login.php">Masuk</a></p>
</div>

<?php require 'includes/footer.php'; ?>
