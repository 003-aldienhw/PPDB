-- ============================================================
-- DATABASE: ppdb_db
-- Studi Kasus: Sistem Informasi PPDB Berbasis Web (SMK Letris Pamulang)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ppdb_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ppdb_db`;

-- ------------------------------------------------------------
-- 1. Tabel users (Menyimpan akun Calon Siswa dan Admin)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `pendaftaran`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('siswa', 'admin') NOT NULL DEFAULT 'siswa',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Tabel pendaftaran (Menyimpan biodata & status PPDB calon siswa)
-- ------------------------------------------------------------
CREATE TABLE `pendaftaran` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `no_pendaftaran` VARCHAR(30) NOT NULL,
  `nisn` VARCHAR(20) NOT NULL,
  `tempat_lahir` VARCHAR(60) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
  `alamat` TEXT NOT NULL,
  `asal_sekolah` VARCHAR(100) NOT NULL,
  `jurusan_pilihan` VARCHAR(80) NOT NULL DEFAULT 'Rekayasa Perangkat Lunak (RPL)',
  `no_hp` VARCHAR(20) NOT NULL,
  `status_pendaftaran` ENUM('Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Perlu Perbaikan', 'Ditolak') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `catatan_admin` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pendaftaran_user` (`user_id`),
  UNIQUE KEY `uq_pendaftaran_nomor` (`no_pendaftaran`),
  UNIQUE KEY `uq_pendaftaran_nisn` (`nisn`),
  CONSTRAINT `fk_pendaftaran_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Data Awal (Seed Akun Admin & Contoh Akun Siswa)
-- Password default untuk kedua akun uji coba: password123
-- ------------------------------------------------------------
INSERT INTO `users` (`nama_lengkap`, `email`, `password_hash`, `role`) VALUES
('Panitia PPDB SMK Letris', 'admin@ppdb.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Aldien Hidayat', 'siswa@ppdb.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa');

INSERT INTO `pendaftaran` (
  `user_id`, `no_pendaftaran`, `nisn`, `tempat_lahir`, `tanggal_lahir`,
  `jenis_kelamin`, `alamat`, `asal_sekolah`, `jurusan_pilihan`, `no_hp`, `status_pendaftaran`
) VALUES (
  2, 'PPDB-2026-0001', '0081234567', 'Tangerang Selatan', '2008-05-14',
  'Laki-laki', 'Jl. Raya Pamulang No. 12, Tangerang Selatan', 'SMP Negeri 1 Pamulang',
  'Rekayasa Perangkat Lunak (RPL)', '081234567890', 'Menunggu Verifikasi'
);
