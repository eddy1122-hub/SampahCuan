# SampahCuan

Aplikasi web berbasis misi untuk mengajak pengguna mengelola sampah menjadi sesuatu yang bernilai.
Pengguna memilih misi (memilah, mengumpulkan, atau menyetor sampah), mengunggah foto bukti,
lalu admin memverifikasi. Misi yang disetujui memberi poin yang dapat ditukar dengan hadiah atau saldo e-wallet.

Dibangun dengan **PHP Native (tanpa framework)** dan **MySQL**.

## Cara Menjalankan di Laptop (XAMPP)

1. Salin folder `sampahcuan` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, buat database baru bernama `sampahcuan`,
   klik database tersebut, pilih tab **Import**, lalu import file `database/sampahcuan.sql`.
4. Salin `config/database.example.php` menjadi `config/database.php`
   (isinya sudah untuk XAMPP: user `root`, password kosong).
5. Buka `http://localhost/sampahcuan`.

## Cara Online di Hosting (cPanel + GitHub)

1. Di Terminal cPanel: `cd public_html` lalu `git clone https://github.com/<akun>/sampahcuan.git .`
2. Buat database + user di menu **MySQL Databases** (beri ALL PRIVILEGES).
3. Buka **phpMyAdmin**, pilih database tersebut, tab **Import**, import `database/sampahcuan.sql`.
4. Di Terminal: `cp config/database.example.php config/database.php`, lalu edit file itu
   lewat File Manager dan isi nama database, user, dan password dari langkah 2.
5. Buka domain Anda. Untuk update kode berikutnya cukup `cd public_html` lalu `git pull`.

`config/database.php` dan isi folder `uploads/` tidak ikut ke GitHub (lihat `.gitignore`).

## Akun Demo

| Role  | Email                 | Password |
|-------|-----------------------|----------|
| Admin | admin@sampahcuan.id   | admin123 |
| User  | budi@gmail.com        | user123  |

## Fitur

**Pengguna**
- Daftar akun dan login
- Melihat daftar misi + filter kategori (Memilah, Mengumpulkan, Menyetor)
- Mengerjakan misi dengan mengunggah foto bukti
- Riwayat misi beserta status verifikasi dan catatan admin
- Menukar poin dengan hadiah barang atau saldo e-wallet, serta riwayat penukaran

**Admin**
- Dashboard ringkasan dan antrean verifikasi
- Verifikasi bukti misi (setujui menambah poin, tolak wajib diberi alasan)
- Kelola misi (tambah, ubah, hapus, aktif/nonaktif)
- Kelola hadiah dan stok
- Proses penukaran (selesai / tolak, poin dan stok dikembalikan otomatis jika ditolak)
- Data pengguna dengan pencarian

## Struktur Folder

```
sampahcuan/
├── index.php, login.php, register.php, logout.php
├── config/koneksi.php      # koneksi database
├── config/database.example.php  # contoh pengaturan database (salin ke database.php)
├── includes/               # header, footer, fungsi bantu
├── user/                   # halaman pengguna
├── admin/                  # halaman admin
├── assets/css/style.css
├── uploads/                # foto bukti misi
└── database/sampahcuan.sql
```

## Rancangan Database (5 tabel)

- **users** (id_user PK, nama, email, password, no_hp, role, poin, created_at)
- **misi** (id_misi PK, judul, deskripsi, kategori, poin, status, created_at)
- **pengerjaan_misi** (id_pengerjaan PK, id_user FK, id_misi FK, bukti_foto, keterangan, status, catatan_admin, poin_diperoleh, tgl_kirim, tgl_verifikasi)
- **hadiah** (id_hadiah PK, nama_hadiah, deskripsi, jenis, poin_dibutuhkan, stok)
- **penukaran** (id_penukaran PK, id_user FK, id_hadiah FK, poin_digunakan, status, tgl_tukar)

Relasi:
- users 1 — N pengerjaan_misi N — 1 misi
- users 1 — N penukaran N — 1 hadiah

## Keamanan yang Diterapkan

- Password di-hash dengan `password_hash()`
- Semua query memakai prepared statement (aman dari SQL Injection)
- Output di-escape dengan `htmlspecialchars()` (aman dari XSS)
- Token CSRF pada setiap form
- Validasi upload berdasarkan isi file (hanya JPG/PNG/WEBP, maks. 2 MB)
- Transaksi database saat menambah/mengurangi poin agar tidak terjadi poin ganda
