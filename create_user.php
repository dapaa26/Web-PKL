<?php
require_once 'config/koneksi.php';

// Password yang akan digunakan
$password = '123456';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Buat user admin baru
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, anggota_id) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', $hashedPassword, 'admin', null]);
    
    // Buat user anggota baru
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, anggota_id) VALUES (?, ?, ?, ?)");
    $stmt->execute(['user', $hashedPassword, 'anggota', null]);
    
    echo "User berhasil dibuat!<br>";
    echo "Username: admin, Password: $password<br>";
    echo "Username: user, Password: $password<br>";
    
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "User sudah ada, update password saja...<br>";
        
        // Update password untuk user yang sudah ada
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$hashedPassword, 'admin']);
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$hashedPassword, 'user']);
        
        echo "Password berhasil diupdate!<br>";
        echo "Username: admin, Password: $password<br>";
        echo "Username: user, Password: $password<br>";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
