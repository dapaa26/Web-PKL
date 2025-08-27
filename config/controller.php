<?php
session_start();
require_once __DIR__ . '/koneksi.php';

class Controller {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Fungsi untuk login
    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['anggota_id'] = $user['anggota_id'];
            return true;
        }
        return false;
    }
    
    // Fungsi untuk logout
    public function logout() {
        session_destroy();
        header('Location: login.php');
        exit();
    }
    
    // Fungsi untuk mendapatkan semua anggota
    public function getAllAnggota() {
        $stmt = $this->pdo->query("SELECT * FROM anggota ORDER BY nama");
        return $stmt->fetchAll();
    }
    
    // Fungsi untuk mendapatkan anggota berdasarkan ID
    public function getAnggotaById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM anggota WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Fungsi untuk menambah anggota
    public function addAnggota($data) {
        $stmt = $this->pdo->prepare("INSERT INTO anggota (nama, nim, email, jurusan, angkatan, alamat, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$data['nama'], $data['nim'], $data['email'], $data['jurusan'], $data['angkatan'], $data['alamat'], $data['no_hp']]);
    }
    
    // Fungsi untuk update anggota
    public function updateAnggota($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE anggota SET nama = ?, nim = ?, email = ?, jurusan = ?, angkatan = ?, alamat = ?, no_hp = ? WHERE id = ?");
        return $stmt->execute([$data['nama'], $data['nim'], $data['email'], $data['jurusan'], $data['angkatan'], $data['alamat'], $data['no_hp'], $id]);
    }
    
    // Fungsi untuk menghapus anggota
    public function deleteAnggota($id) {
        $stmt = $this->pdo->prepare("DELETE FROM anggota WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Fungsi untuk mendapatkan daftar hadir
    public function getDaftarHadir($tanggal = null) {
        if ($tanggal) {
            $stmt = $this->pdo->prepare("
                SELECT dh.*, a.nama, a.nim 
                FROM daftar_hadir dh 
                JOIN anggota a ON dh.anggota_id = a.id 
                WHERE dh.tanggal = ? 
                ORDER BY a.nama
            ");
            $stmt->execute([$tanggal]);
        } else {
            $stmt = $this->pdo->query("
                SELECT dh.*, a.nama, a.nim 
                FROM daftar_hadir dh 
                JOIN anggota a ON dh.anggota_id = a.id 
                ORDER BY dh.tanggal DESC, a.nama
            ");
        }
        return $stmt->fetchAll();
    }
    
    // Fungsi untuk mendapatkan daftar hadir berdasarkan ID
    public function getDaftarHadirById($id) {
        $stmt = $this->pdo->prepare("
            SELECT dh.*, a.nama, a.nim 
            FROM daftar_hadir dh 
            JOIN anggota a ON dh.anggota_id = a.id 
            WHERE dh.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Fungsi untuk menambah daftar hadir
    public function addDaftarHadir($data) {
        $stmt = $this->pdo->prepare("INSERT INTO daftar_hadir (anggota_id, tanggal, waktu_masuk, waktu_keluar, status, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$data['anggota_id'], $data['tanggal'], $data['waktu_masuk'], $data['waktu_keluar'], $data['status'], $data['keterangan']]);
    }
    
    // Fungsi untuk update daftar hadir
    public function updateDaftarHadir($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE daftar_hadir SET waktu_masuk = ?, waktu_keluar = ?, status = ?, keterangan = ? WHERE id = ?");
        return $stmt->execute([$data['waktu_masuk'], $data['waktu_keluar'], $data['status'], $data['keterangan'], $id]);
    }
    
    // Fungsi untuk menghapus daftar hadir
    public function deleteDaftarHadir($id) {
        $stmt = $this->pdo->prepare("DELETE FROM daftar_hadir WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Fungsi untuk mendapatkan semua kegiatan
    public function getAllKegiatan() {
        $stmt = $this->pdo->query("SELECT * FROM kegiatan ORDER BY tanggal_mulai DESC");
        return $stmt->fetchAll();
    }
    
    // Fungsi untuk mendapatkan kegiatan berdasarkan ID
    public function getKegiatanById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM kegiatan WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Fungsi untuk menambah kegiatan
    public function addKegiatan($data) {
        $stmt = $this->pdo->prepare("INSERT INTO kegiatan (nama_kegiatan, deskripsi, tanggal_mulai, tanggal_selesai, lokasi, status) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$data['nama_kegiatan'], $data['deskripsi'], $data['tanggal_mulai'], $data['tanggal_selesai'], $data['lokasi'], $data['status']]);
    }
    
    // Fungsi untuk update kegiatan
    public function updateKegiatan($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE kegiatan SET nama_kegiatan = ?, deskripsi = ?, tanggal_mulai = ?, tanggal_selesai = ?, lokasi = ?, status = ? WHERE id = ?");
        return $stmt->execute([$data['nama_kegiatan'], $data['deskripsi'], $data['tanggal_mulai'], $data['tanggal_selesai'], $data['lokasi'], $data['status'], $id]);
    }
    
    // Fungsi untuk menghapus kegiatan
    public function deleteKegiatan($id) {
        $stmt = $this->pdo->prepare("DELETE FROM kegiatan WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Fungsi untuk mendapatkan laporan kegiatan
    public function getLaporanKegiatan($kegiatan_id = null) {
        if ($kegiatan_id) {
            $stmt = $this->pdo->prepare("
                SELECT lk.*, k.nama_kegiatan, a.nama as nama_anggota 
                FROM laporan_kegiatan lk 
                JOIN kegiatan k ON lk.kegiatan_id = k.id 
                JOIN anggota a ON lk.anggota_id = a.id 
                WHERE lk.kegiatan_id = ? 
                ORDER BY lk.tanggal_laporan DESC
            ");
            $stmt->execute([$kegiatan_id]);
        } else {
            $stmt = $this->pdo->query("
                SELECT lk.*, k.nama_kegiatan, a.nama as nama_anggota 
                FROM laporan_kegiatan lk 
                JOIN kegiatan k ON lk.kegiatan_id = k.id 
                JOIN anggota a ON lk.anggota_id = a.id 
                ORDER BY lk.tanggal_laporan DESC
            ");
        }
        return $stmt->fetchAll();
    }
    
    // Fungsi untuk mendapatkan laporan kegiatan berdasarkan ID
    public function getLaporanKegiatanById($id) {
        $stmt = $this->pdo->prepare("
            SELECT lk.*, k.nama_kegiatan, a.nama as nama_anggota 
            FROM laporan_kegiatan lk 
            JOIN kegiatan k ON lk.kegiatan_id = k.id 
            JOIN anggota a ON lk.anggota_id = a.id 
            WHERE lk.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Fungsi untuk menambah laporan kegiatan
    public function addLaporanKegiatan($data) {
        $stmt = $this->pdo->prepare("INSERT INTO laporan_kegiatan (kegiatan_id, anggota_id, judul_laporan, isi_laporan, file_laporan, tanggal_laporan, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$data['kegiatan_id'], $data['anggota_id'], $data['judul_laporan'], $data['isi_laporan'], $data['file_laporan'], $data['tanggal_laporan'], $data['status']]);
    }
    
    // Fungsi untuk update laporan kegiatan
    public function updateLaporanKegiatan($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE laporan_kegiatan SET judul_laporan = ?, isi_laporan = ?, file_laporan = ?, status = ? WHERE id = ?");
        return $stmt->execute([$data['judul_laporan'], $data['isi_laporan'], $data['file_laporan'], $data['status'], $id]);
    }
    
    // Fungsi untuk menghapus laporan kegiatan
    public function deleteLaporanKegiatan($id) {
        $stmt = $this->pdo->prepare("DELETE FROM laporan_kegiatan WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Fungsi untuk upload file
    public function uploadFile($file, $target_dir = 'uploads/') {
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $target_file = $target_dir . basename($file["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        
        // Check if file already exists
        if (file_exists($target_file)) {
            $target_file = $target_dir . time() . '_' . basename($file["name"]);
        }
        
        // Check file size
        if ($file["size"] > 5000000) {
            return false;
        }
        
        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "pdf" && $imageFileType != "doc" && $imageFileType != "docx") {
            return false;
        }
        
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $target_file;
        } else {
            return false;
        }
    }
    
    // ========== USER MANAGEMENT FUNCTIONS ==========
    
    // Fungsi untuk mendapatkan semua users
    public function getAllUsers() {
        $stmt = $this->pdo->query("
            SELECT u.*, a.nama as nama_anggota 
            FROM users u 
            LEFT JOIN anggota a ON u.anggota_id = a.id 
            ORDER BY u.created_at DESC
        ");
        return $stmt->fetchAll();
    }
    
    // Fungsi untuk mendapatkan user berdasarkan ID
    public function getUserById($id) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, a.nama as nama_anggota 
            FROM users u 
            LEFT JOIN anggota a ON u.anggota_id = a.id 
            WHERE u.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Fungsi untuk menambah user
    public function addUser($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Handle anggota_id - convert empty string to null
        $anggota_id = (!empty($data['anggota_id'])) ? $data['anggota_id'] : null;
        
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password, role, anggota_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['username'], $hashedPassword, $data['role'], $anggota_id]);
    }
    
    // Fungsi untuk update user
    public function updateUser($id, $data) {
        // Handle anggota_id - convert empty string to null
        $anggota_id = (!empty($data['anggota_id'])) ? $data['anggota_id'] : null;
        
        if (!empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE users SET username = ?, password = ?, role = ?, anggota_id = ? WHERE id = ?");
            return $stmt->execute([$data['username'], $hashedPassword, $data['role'], $anggota_id, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET username = ?, role = ?, anggota_id = ? WHERE id = ?");
            return $stmt->execute([$data['username'], $data['role'], $anggota_id, $id]);
        }
    }
    
    // Fungsi untuk menghapus user
    public function deleteUser($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Fungsi untuk mengecek username sudah ada atau belum
    public function isUsernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$username, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
        }
        return $stmt->fetchColumn() > 0;
    }
}

$controller = new Controller($pdo);
?>
