<?php
require 'config/koneksi.php';

if (!empty($_SESSION['id_user'])) {
    redirect($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php');
}

$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = ambil_satu($koneksi, 'SELECT * FROM users WHERE email = ?', 's', [$email]);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        set_pesan('sukses', 'Selamat datang, ' . $user['nama'] . '!');
        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php');
    } else {
        set_pesan('error', 'Email atau password salah.');
        redirect('login.php');
    }
}

$judul_halaman = 'Masuk';
require 'includes/header.php';
?>

<div class="form-box">
    <div class="maskot"><?= logo_svg(48) ?></div>
    <h2>Masuk ke SampahCuan</h2>
    <form method="post">
        <?= csrf_field() ?>
        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn btn-penuh">Masuk</button>
    </form>
    <p class="teks-kecil">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>

<?php require 'includes/footer.php'; ?>
