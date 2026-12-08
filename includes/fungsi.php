<?php
// =====================================================
// Fungsi-fungsi bantu yang dipakai di semua halaman
// =====================================================

// Mengamankan teks sebelum ditampilkan (mencegah XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Pindah ke halaman lain (path relatif terhadap folder aplikasi)
function redirect($path)
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

// Pesan sekali tampil (notifikasi sukses / gagal)
function set_pesan($tipe, $isi)
{
    $_SESSION['pesan'] = ['tipe' => $tipe, 'isi' => $isi];
}

function tampil_pesan()
{
    if (!empty($_SESSION['pesan'])) {
        $p = $_SESSION['pesan'];
        unset($_SESSION['pesan']);
        echo '<div class="alert alert-' . e($p['tipe']) . '">' . e($p['isi']) . '</div>';
    }
}

// Token CSRF untuk keamanan form
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function cek_csrf()
{
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? null)) {
        die('Permintaan tidak valid. Silakan muat ulang halaman.');
    }
}

// Wajib login; $role = 'admin' atau 'user'
function wajib_login($role = null)
{
    if (empty($_SESSION['id_user'])) {
        set_pesan('error', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }
    if ($role !== null && $_SESSION['role'] !== $role) {
        redirect($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php');
    }
}

// Ambil semua baris hasil prepared statement sebagai array asosiatif.
// Tidak memakai mysqli_stmt_get_result() agar jalan juga di hosting
// yang PHP-nya tanpa driver mysqlnd.
function baca_hasil($stmt)
{
    $meta = mysqli_stmt_result_metadata($stmt);
    if (!$meta) {
        return [];
    }
    $baris = [];
    $ikat  = [];
    while ($kolom = mysqli_fetch_field($meta)) {
        $baris[$kolom->name] = null;
        $ikat[] = &$baris[$kolom->name];
    }
    mysqli_stmt_bind_result($stmt, ...$ikat);
    $data = [];
    while (mysqli_stmt_fetch($stmt)) {
        $salinan = [];
        foreach ($baris as $nama => $nilai) {
            $salinan[$nama] = $nilai;
        }
        $data[] = $salinan;
    }
    return $data;
}

// Ambil satu baris data dengan prepared statement
function ambil_satu($koneksi, $sql, $tipe = '', $params = [])
{
    $data = ambil_semua($koneksi, $sql, $tipe, $params);
    return $data ? $data[0] : null;
}

// Ambil banyak baris data
function ambil_semua($koneksi, $sql, $tipe = '', $params = [])
{
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$params);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $data = baca_hasil($stmt);
    mysqli_stmt_close($stmt);
    return $data;
}

// Jalankan INSERT / UPDATE / DELETE
function jalankan($koneksi, $sql, $tipe = '', $params = [])
{
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$params);
    }
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt);
}

// Format tanggal Indonesia
function tgl($datetime)
{
    if (!$datetime) return '-';
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($datetime);
    return date('d', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y, H:i', $t);
}

// Label status berwarna
function badge($status)
{
    return '<span class="badge badge-' . e($status) . '">' . e(ucfirst($status)) . '</span>';
}

// Ambil poin terbaru user dari database
function poin_user($koneksi, $id_user)
{
    $r = ambil_satu($koneksi, 'SELECT poin FROM users WHERE id_user = ?', 'i', [$id_user]);
    return (int) ($r['poin'] ?? 0);
}

// Label kategori/jenis (warna mengikuti tempat sampah terpilah)
function tag($teks)
{
    return '<span class="tag tag-' . e(strtolower($teks)) . '">' . e($teks) . '</span>';
}

// Logo SampahCuan: tempat sampah dengan koin di kotak hijau pinus
function logo_svg($s = 36)
{
    return '<svg width="' . (int) $s . '" height="' . (int) $s . '" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<rect width="40" height="40" rx="10" fill="#1F4A3A"/>'
        . '<path d="M12.5 16h15l-1.6 14.2a2 2 0 0 1-2 1.8h-7.8a2 2 0 0 1-2-1.8z" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/>'
        . '<path d="M10.5 13h19M17 13v-2.2a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1V13" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<path d="M18 20v7M22 20v7" stroke="#fff" stroke-width="2" stroke-linecap="round" opacity=".7"/>'
        . '<circle cx="30.5" cy="9.5" r="5.5" fill="#E0A126" stroke="#1F4A3A" stroke-width="2"/>'
        . '</svg>';
}
