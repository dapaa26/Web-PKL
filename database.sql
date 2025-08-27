-- Database: pkl_dapp
CREATE DATABASE IF NOT EXISTS pkl_dapp;
USE pkl_dapp;

-- Tabel anggota
CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(20) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    angkatan INT NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(15),
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel daftar_hadir
CREATE TABLE daftar_hadir (
    id INT AUTO_INCREMENT PRIMARY KEY,
    anggota_id INT NOT NULL,
    tanggal DATE NOT NULL,
    waktu_masuk TIME,
    waktu_keluar TIME,
    status ENUM('hadir', 'sakit', 'izin', 'alpha') DEFAULT 'hadir',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE CASCADE
);

-- Tabel kegiatan
CREATE TABLE kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kegiatan VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    lokasi VARCHAR(200),
    status ENUM('rencana', 'berlangsung', 'selesai', 'dibatalkan') DEFAULT 'rencana',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel laporan_kegiatan
CREATE TABLE laporan_kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kegiatan_id INT NOT NULL,
    anggota_id INT NOT NULL,
    judul_laporan VARCHAR(200) NOT NULL,
    isi_laporan TEXT NOT NULL,
    file_laporan VARCHAR(255),
    tanggal_laporan DATE NOT NULL,
    status ENUM('draft', 'submitted', 'approved', 'rejected') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kegiatan_id) REFERENCES kegiatan(id) ON DELETE CASCADE,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE CASCADE
);

-- Tabel users untuk login
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'anggota') DEFAULT 'anggota',
    anggota_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE SET NULL
);

-- Insert data contoh
INSERT INTO anggota (nama, nim, email, jurusan, angkatan, alamat, no_hp) VALUES
('Ahmad Fauzi', '2021001', 'ahmad@example.com', 'Teknik Informatika', 2021, 'Jl. Contoh No. 1', '081234567890'),
('Siti Nurhaliza', '2021002', 'siti@example.com', 'Sistem Informasi', 2021, 'Jl. Contoh No. 2', '081234567891'),
('Budi Santoso', '2021003', 'budi@example.com', 'Teknik Informatika', 2021, 'Jl. Contoh No. 3', '081234567892');

INSERT INTO kegiatan (nama_kegiatan, deskripsi, tanggal_mulai, tanggal_selesai, lokasi, status) VALUES
('Workshop Web Development', 'Workshop pembuatan website menggunakan HTML, CSS, dan JavaScript', '2024-01-15', '2024-01-17', 'Lab Komputer', 'selesai'),
('Seminar Teknologi', 'Seminar tentang perkembangan teknologi terkini', '2024-02-01', '2024-02-01', 'Aula Kampus', 'rencana'),
('Pelatihan Database', 'Pelatihan penggunaan database MySQL dan PostgreSQL', '2024-01-20', '2024-01-22', 'Lab Database', 'berlangsung');

INSERT INTO users (username, password, role, anggota_id) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL),
('ahmad', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 1),
('siti', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 2); 