CREATE DATABASE IF NOT EXISTS db_ppdb_aldien;
USE db_ppdb_aldien;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('siswa', 'admin') DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jurusan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_jurusan VARCHAR(10) NOT NULL UNIQUE,
    nama_jurusan VARCHAR(80) NOT NULL,
    kuota INT DEFAULT 36
);

INSERT INTO jurusan (kode_jurusan, nama_jurusan, kuota) VALUES 
('RPL', 'Rekayasa Perangkat Lunak', 36),
('TKJ', 'Teknik Komputer dan Jaringan', 36),
('DKV', 'Desain Komunikasi Visual', 36),
('AKL', 'Akuntansi dan Keuangan Lembaga', 36);

CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    jurusan_id INT UNSIGNED NOT NULL,
    no_pendaftaran VARCHAR(30) NOT NULL UNIQUE,
    nisn VARCHAR(20) NOT NULL UNIQUE,
    tempat_lahir VARCHAR(60) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    alamat TEXT NOT NULL,
    asal_sekolah VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    status_pendaftaran ENUM('Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Perlu Perbaikan', 'Ditolak') DEFAULT 'Menunggu Verifikasi',
    catatan_admin VARCHAR(255) DEFAULT NULL,
    nilai_rata_rata DECIMAL(5,2) NOT NULL,
    nama_orang_tua VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (jurusan_id) REFERENCES jurusan(id) ON DELETE RESTRICT
);