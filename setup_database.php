<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'pkl_dapp';

try {
    // Koneksi ke MySQL tanpa database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buat database jika belum ada
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $database");
    echo "Database $database berhasil dibuat/ditemukan<br>";
    
    // Pilih database
    $pdo->exec("USE $database");
    
    // Buat tabel users
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'anggota') DEFAULT 'anggota',
        anggota_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Tabel users berhasil dibuat/ditemukan<br>";
    
    // Buat tabel anggota
    $sql = "CREATE TABLE IF NOT EXISTS anggota (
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
    )";
    $pdo->exec($sql);
    echo "Tabel anggota berhasil dibuat/ditemukan<br>";
    
    // Buat tabel kegiatan
    $sql = "CREATE TABLE IF NOT EXISTS kegiatan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_kegiatan VARCHAR(200) NOT NULL,
        deskripsi TEXT,
        tanggal_mulai DATE NOT NULL,
        tanggal_selesai DATE NOT NULL,
        lokasi VARCHAR(200),
        status ENUM('rencana', 'berlangsung', 'selesai', 'dibatalkan') DEFAULT 'rencana',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Tabel kegiatan berhasil dibuat/ditemukan<br>";
    
    // Buat tabel daftar_hadir
    $sql = "CREATE TABLE IF NOT EXISTS daftar_hadir (
        id INT AUTO_INCREMENT PRIMARY KEY,
        anggota_id INT NOT NULL,
        tanggal DATE NOT NULL,
        waktu_masuk TIME,
        waktu_keluar TIME,
        status ENUM('hadir', 'sakit', 'izin', 'alpha') DEFAULT 'hadir',
        keterangan TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Tabel daftar_hadir berhasil dibuat/ditemukan<br>";
    
    // Buat tabel laporan_kegiatan
    $sql = "CREATE TABLE IF NOT EXISTS laporan_kegiatan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kegiatan_id INT NOT NULL,
        anggota_id INT NOT NULL,
        judul_laporan VARCHAR(200) NOT NULL,
        isi_laporan TEXT NOT NULL,
        file_laporan VARCHAR(255),
        tanggal_laporan DATE NOT NULL,
        status ENUM('draft', 'submitted', 'approved', 'rejected') DEFAULT 'draft',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Tabel laporan_kegiatan berhasil dibuat/ditemukan<br>";
    
    echo "<br>Setup database selesai!<br>";
    echo "Sekarang jalankan create_user.php untuk membuat user login<br>";
    
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
