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

INSERT INTO users (id, nama_lengkap, email, password_hash, role) VALUES 
(1, 'Panitia Admin PPDB', 'admin@smkletris.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'Ahmad Fauzan', 'fauzan@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
(3, 'Siti Nurhaliza', 'siti.nur@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
(4, 'Rizky Pratama', 'rizky.pratama@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa');

INSERT INTO pendaftaran (
    user_id, jurusan_id, no_pendaftaran, nisn, tempat_lahir, tanggal_lahir, 
    jenis_kelamin, alamat, asal_sekolah, no_hp, status_pendaftaran, catatan_admin, 
    nilai_rata_rata, nama_orang_tua
) VALUES 
(
    2, 1, 'PPDB-2026-0001', '0081122334', 'Tangerang Selatan', '2008-04-12', 
    'Laki-laki', 'Jl. Siliwangi No. 15, Pamulang Barat, Tangerang Selatan', 'SMP Negeri 1 Pamulang', 
    '081234567801', 'Diterima', 'Berkas lengkap dan nilai memenuhi syarat.', 
    89.50, 'Budi Santoso'
),
(
    3, 3, 'PPDB-2026-0002', '0082233445', 'Jakarta', '2008-08-23', 
    'Perempuan', 'Jl. Surya Kencana Blok C No. 8, Pamulang Timur', 'MTs Negeri 1 Tangerang Selatan', 
    '081234567802', 'Menunggu Verifikasi', NULL, 
    86.75, 'Hendra Wijaya'
),
(
    4, 2, 'PPDB-2026-0003', '0083344556', 'Bogor', '2008-11-05', 
    'Laki-laki', 'Perum Villa Pamulang Blok D2 No. 10, Pondok Benda', 'SMP Islam Al-Azhar Pamulang', 
    '081234567803', 'Perlu Perbaikan', 'Mohon periksa kembali penulisan nama jalan pada alamat.', 
    82.00, 'Agus Salim'
);