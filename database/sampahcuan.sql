-- =====================================================
-- Database SampahCuan
-- Aplikasi misi pengelolaan sampah berbasis poin
-- =====================================================

-- Cara import: buat/pilih database dulu di phpMyAdmin
-- (laptop: sampahcuan | hosting cPanel: namaakun_sampahcuan), lalu tab Import.

DROP TABLE IF EXISTS penukaran;
DROP TABLE IF EXISTS pengerjaan_misi;
DROP TABLE IF EXISTS hadiah;
DROP TABLE IF EXISTS misi;
DROP TABLE IF EXISTS users;

-- 1. Tabel users : menyimpan data admin dan pengguna
CREATE TABLE users (
  id_user     INT AUTO_INCREMENT PRIMARY KEY,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(100) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,
  no_hp       VARCHAR(20),
  role        ENUM('admin','user') NOT NULL DEFAULT 'user',
  poin        INT NOT NULL DEFAULT 0,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel misi : daftar misi yang bisa dikerjakan pengguna
CREATE TABLE misi (
  id_misi     INT AUTO_INCREMENT PRIMARY KEY,
  judul       VARCHAR(150) NOT NULL,
  deskripsi   TEXT NOT NULL,
  kategori    ENUM('Memilah','Mengumpulkan','Menyetor') NOT NULL,
  poin        INT NOT NULL,
  status      ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel pengerjaan_misi : bukti misi yang dikirim pengguna
CREATE TABLE pengerjaan_misi (
  id_pengerjaan   INT AUTO_INCREMENT PRIMARY KEY,
  id_user         INT NOT NULL,
  id_misi         INT NOT NULL,
  bukti_foto      VARCHAR(255) NOT NULL,
  keterangan      TEXT,
  status          ENUM('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  catatan_admin   VARCHAR(255),
  poin_diperoleh  INT NOT NULL DEFAULT 0,
  tgl_kirim       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  tgl_verifikasi  DATETIME NULL,
  FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
  FOREIGN KEY (id_misi) REFERENCES misi(id_misi) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel hadiah : hadiah / uang yang bisa ditukar dengan poin
CREATE TABLE hadiah (
  id_hadiah        INT AUTO_INCREMENT PRIMARY KEY,
  nama_hadiah      VARCHAR(150) NOT NULL,
  deskripsi        TEXT,
  jenis            ENUM('Barang','Saldo') NOT NULL,
  poin_dibutuhkan  INT NOT NULL,
  stok             INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- 5. Tabel penukaran : riwayat penukaran poin ke hadiah
CREATE TABLE penukaran (
  id_penukaran    INT AUTO_INCREMENT PRIMARY KEY,
  id_user         INT NOT NULL,
  id_hadiah       INT NOT NULL,
  poin_digunakan  INT NOT NULL,
  status          ENUM('diproses','selesai','ditolak') NOT NULL DEFAULT 'diproses',
  tgl_tukar       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user)   REFERENCES users(id_user)   ON DELETE CASCADE,
  FOREIGN KEY (id_hadiah) REFERENCES hadiah(id_hadiah) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Data awal
-- Password admin : admin123   |  Password user : user123
-- =====================================================
INSERT INTO users (nama, email, password, no_hp, role, poin) VALUES
('Admin SampahCuan', 'admin@sampahcuan.id', '$2y$10$6xSNkK.Qhg6cg2RpK17zKO4tUaAYasnM048ZwfsPpVgO9tvrrWWWi', '081200000001', 'admin', 0),
('Budi Santoso',     'budi@gmail.com',      '$2y$10$8UMowEd34zSSks/BsNNEF.RN.qWDhOAS5nJhiqbdJ4dL3CNzmwitq',  '081200000002', 'user', 150);

INSERT INTO misi (judul, deskripsi, kategori, poin) VALUES
('Pilah Sampah Organik & Anorganik', 'Pisahkan sampah rumah tangga ke dalam dua wadah: organik dan anorganik. Foto kedua wadah yang sudah terisi.', 'Memilah', 20),
('Kumpulkan 1 kg Botol Plastik', 'Kumpulkan minimal 1 kg botol plastik bekas, bersihkan, lalu foto di atas timbangan.', 'Mengumpulkan', 50),
('Kumpulkan Kardus Bekas', 'Kumpulkan minimal 5 lembar kardus bekas, lipat rapi, dan foto tumpukannya.', 'Mengumpulkan', 30),
('Setor ke Bank Sampah', 'Setorkan sampah daur ulang ke bank sampah terdekat. Foto bukti/nota setoran dari bank sampah.', 'Menyetor', 100),
('Pilah Sampah Elektronik', 'Pisahkan baterai bekas dan barang elektronik kecil yang rusak, lalu foto hasil pemilahannya.', 'Memilah', 40);

INSERT INTO hadiah (nama_hadiah, deskripsi, jenis, poin_dibutuhkan, stok) VALUES
('Tumbler Ramah Lingkungan', 'Tumbler stainless 500 ml', 'Barang', 300, 20),
('Tas Belanja Kain', 'Tas belanja lipat pengganti kantong plastik', 'Barang', 150, 30),
('Saldo E-Wallet Rp10.000', 'Dikirim ke nomor HP terdaftar', 'Saldo', 200, 100),
('Saldo E-Wallet Rp25.000', 'Dikirim ke nomor HP terdaftar', 'Saldo', 450, 100);
