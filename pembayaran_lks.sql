-- Database: ujikolaborasinita
-- Table: pembayaran_lks

CREATE DATABASE IF NOT EXISTS ujikolaborasinita;

USE ujikolaborasinita;

-- Membuat tabel pembayaran_lks
CREATE TABLE pembayaran_lks (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(255) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    nama_lks VARCHAR(255) NOT NULL,
    harga_lks DECIMAL(10,2) NOT NULL,
    tanggal_pembayaran DATE NOT NULL DEFAULT CURRENT_DATE,
    status VARCHAR(20) NOT NULL DEFAULT 'Belum Lunas'
);

-- Membuat tabel users
CREATE TABLE users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert default user
INSERT INTO users (username, password) VALUES ('admin', MD5('admin123'));

-- Contoh data untuk tabel pembayaran_lks
INSERT INTO pembayaran_lks (nama_siswa, kelas, jurusan, nama_lks, harga_lks, tanggal_pembayaran, status) VALUES
('Ahmad Rizki', '12 IPA 1', 'IPA', 'Kursus Bahasa Inggris', 500000.00, '2025-11-22', 'Belum Lunas'),
('Sari Dewi', '11 IPS 2', 'IPS', 'Kursus Matematika', 450000.00, '2025-11-20', 'Lunas'),
('Budi Santoso', '10 SMP 3', 'Umum', 'Kursus Fisika', 400000.00, '2025-11-18', 'Belum Lunas'),
('Maya Sari', '12 SMA 1', 'IPA', 'Kursus Kimia', 550000.00, '2025-11-19', 'Lunas'),
('Dimas Pratama', '11 SMA 2', 'IPS', 'Kursus Bahasa Indonesia', 300000.00, '2025-11-21', 'Belum Lunas');
