<?php
require_once 'config/koneksi.php';

// Username dan password baru yang akan dibuat
$newUsers = [
    [
        'username' => 'admin123',
        'password' => 'admin123',
        'role' => 'admin',
        'anggota_id' => null
    ],
    [
        'username' => 'user123',
        'password' => 'user123',
        'role' => 'anggota',
        'anggota_id' => null
    ],
    [
        'username' => 'test',
        'password' => 'test123',
        'role' => 'anggota',
        'anggota_id' => null
    ]
];

echo "<h2>Membuat User Baru</h2>";

foreach ($newUsers as $user) {
    try {
        // Hash password
        $hashedPassword = password_hash($user['password'], PASSWORD_DEFAULT);
        
        // Cek apakah user sudah ada
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$user['username']]);
        $exists = $stmt->fetchColumn();
        
        if ($exists) {
            // Update password jika user sudah ada
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
            $stmt->execute([$hashedPassword, $user['username']]);
            echo "✅ <strong>{$user['username']}</strong> - Password berhasil diupdate!<br>";
        } else {
            // Buat user baru
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, anggota_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user['username'], $hashedPassword, $user['role'], $user['anggota_id']]);
            echo "✅ <strong>{$user['username']}</strong> - User baru berhasil dibuat!<br>";
        }
        
    } catch (PDOException $e) {
        echo "❌ Error untuk user {$user['username']}: " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<h3>📋 Daftar Username dan Password Baru:</h3>";
echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 20px;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th style='padding: 10px; text-align: left;'>Username</th>";
echo "<th style='padding: 10px; text-align: left;'>Password</th>";
echo "<th style='padding: 10px; text-align: left;'>Role</th>";
echo "</tr>";

foreach ($newUsers as $user) {
    echo "<tr>";
    echo "<td style='padding: 10px;'><strong>{$user['username']}</strong></td>";
    echo "<td style='padding: 10px;'>{$user['password']}</td>";
    echo "<td style='padding: 10px;'>{$user['role']}</td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";
echo "<h3>🚀 Cara Login:</h3>";
echo "1. Buka: <a href='login.php'>http://localhost/pkl-dapp/login.php</a><br>";
echo "2. Gunakan salah satu username dan password di atas<br>";
echo "3. Klik tombol Login<br>";

echo "<hr>";
echo "<h3>⚠️ Keamanan:</h3>";
echo "Setelah berhasil login, hapus file ini untuk keamanan!<br>";
echo "File ini hanya untuk setup awal sistem.<br>";
?>
