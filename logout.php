<?php
require_once 'config/controller.php';

// Pastikan controller sudah diinisialisasi
if (isset($controller)) {
    $controller->logout();
} else {
    // Jika controller tidak tersedia, lakukan logout manual
    session_start();
    session_destroy();
    header('Location: login.php');
    exit();
}
?> 