CREATE DATABASE IF NOT EXISTS sikap_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sikap_db;

-- ========================
-- USERS
-- ========================
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('guru', 'kesiswaan', 'kepala_sekolah') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================
-- KELAS
-- ========================
CREATE TABLE kelas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kelas VARCHAR(50) NOT NULL UNIQUE,
  wali_kelas_id INT UNSIGNED NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (wali_kelas_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ========================
-- SISWA
-- ========================
CREATE TABLE siswa (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kelas_id INT UNSIGNED NOT NULL,
  no_absen INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE RESTRICT,
  UNIQUE KEY uq_absen_per_kelas (kelas_id, no_absen)
) ENGINE=InnoDB;

-- ========================
-- KATEGORI & JENIS PELANGGARAN
-- ========================
CREATE TABLE jenis_pelanggaran (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  nama_pelanggaran VARCHAR(150) NOT NULL,
  poin_pelanggaran DECIMAL(5,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_nama_per_kategori (nama_kategori, nama_pelanggaran)
) ENGINE=InnoDB;

-- ========================
-- PELANGGARAN (transaksi)
-- ========================
CREATE TABLE pelanggaran (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  siswa_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  jenis_pelanggaran_id INT UNSIGNED NOT NULL,
  poin DECIMAL(5,2) NOT NULL,
  tanggal DATE NOT NULL,
  foto_bukti VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (jenis_pelanggaran_id) REFERENCES jenis_pelanggaran(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ========================
-- JENIS PENEBUSAN
-- ========================
CREATE TABLE jenis_penebusan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_tugas VARCHAR(150) NOT NULL UNIQUE,
  poin_penebusan DECIMAL(5,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================
-- PENEBUSAN (transaksi)
-- ========================
CREATE TABLE penebusan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  siswa_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  jenis_penebusan_id INT UNSIGNED NOT NULL,
  poin DECIMAL(5,2) NOT NULL,
  tanggal_awal DATE NOT NULL,
  tanggal_selesai DATE NULL,
  status ENUM('pending', 'selesai', 'ditolak') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (jenis_penebusan_id) REFERENCES jenis_penebusan(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ========================
-- AKUMULASI POIN (per siswa per bulan)
-- ========================
CREATE TABLE akumulasi_poin (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  siswa_id INT UNSIGNED NOT NULL,
  bulan DATE NOT NULL,
  total_poin DECIMAL(6,2) NOT NULL DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
  UNIQUE KEY uq_siswa_bulan (siswa_id, bulan)
) ENGINE=InnoDB;