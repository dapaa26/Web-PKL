<?php
require_once '../config/controller.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$action = $_GET['action'] ?? 'list';
$message = '';
$tanggal_filter = $_GET['tanggal'] ?? date('Y-m-d');

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($action == 'add') {
        $data = [
            'anggota_id' => $_POST['anggota_id'],
            'tanggal' => $_POST['tanggal'],
            'waktu_masuk' => $_POST['waktu_masuk'],
            'waktu_keluar' => $_POST['waktu_keluar'],
            'status' => $_POST['status'],
            'keterangan' => $_POST['keterangan']
        ];
        
        if ($controller->addDaftarHadir($data)) {
            $message = 'Data kehadiran berhasil ditambahkan!';
            $action = 'list';
        } else {
            $message = 'Gagal menambahkan data kehadiran!';
        }
    } elseif ($action == 'edit') {
        $id = $_POST['id'];
        $data = [
            'waktu_masuk' => $_POST['waktu_masuk'],
            'waktu_keluar' => $_POST['waktu_keluar'],
            'status' => $_POST['status'],
            'keterangan' => $_POST['keterangan']
        ];
        
        if ($controller->updateDaftarHadir($id, $data)) {
            $message = 'Data kehadiran berhasil diperbarui!';
            $action = 'list';
        } else {
            $message = 'Gagal memperbarui data kehadiran!';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($controller->deleteDaftarHadir($id)) {
        $message = 'Data kehadiran berhasil dihapus!';
    } else {
        $message = 'Gagal menghapus data kehadiran!';
    }
    $action = 'list';
}

$anggota_list = $controller->getAllAnggota();
$daftar_hadir = $controller->getDaftarHadir($tanggal_filter);
$edit_hadir = null;

if ($action == 'edit' && isset($_GET['id'])) {
    $edit_hadir = $controller->getDaftarHadirById($_GET['id']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hadir - Sistem Manajemen PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #ff6b9d 0%, #c44569 100%);
            min-height: 100vh;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .sidebar-content {
            position: relative;
            z-index: 2;
            padding: 2rem 1.5rem;
        }
        
        .sidebar-brand {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-brand i {
            font-size: 2.5rem;
            background: linear-gradient(45deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            display: block;
        }
        
        .sidebar-brand h5 {
            font-weight: 600;
            margin: 0;
            font-size: 1.1rem;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            border-radius: 12px;
            margin: 5px 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-weight: 500;
        }
        
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }
        
        .sidebar .nav-link:hover::before {
            left: 100%;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(8px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        .main-content {
            background: transparent;
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: none;
            border-radius: 0 0 20px 20px;
            margin-bottom: 2rem;
        }
        
        .navbar-brand {
            font-weight: 600;
            color: #495057;
        }
        
        .navbar-nav .nav-link {
            color: #6c757d;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: #ff6b9d;
        }
        
        .content-wrapper {
            padding: 0 2rem 2rem;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            color: white;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
        }
        
        .card-header .card-title {
            margin: 0;
            font-size: 1.1rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .btn {
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            color: white;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
        }
        
        .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }
        
        .form-control:focus {
            border-color: #ff6b9d;
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.2);
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border: none;
            font-weight: 600;
            color: #495057;
            padding: 1rem 0.75rem;
            background: rgba(255, 107, 157, 0.08);
        }
        
        .table td {
            border: none;
            padding: 1rem 0.75rem;
            vertical-align: middle;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(255, 107, 157, 0.08);
            transform: scale(1.01);
        }
        
        .alert {
            border-radius: 15px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
        }
        
        .alert-success {
            background: rgba(17, 153, 142, 0.1);
            color: #11998e;
            border-left: 4px solid #11998e;
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border-left: 4px solid #dc3545;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .action-buttons .btn {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .date-filter {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .date-filter .form-control {
            min-width: 200px;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 280px;
                z-index: 1050;
                transition: left 0.3s ease;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .content-wrapper {
                padding: 0 1rem 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .date-filter {
                flex-direction: column;
                align-items: stretch;
            }
            
            .date-filter .form-control {
                min-width: auto;
            }
        }
        
        /* Animation for cards */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Mobile menu toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #495057;
            font-size: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }
        
        /* Overlay for mobile menu */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
        
        /* Hide scrollbar for table-responsive */
        .card .table-responsive {
            overflow-x: hidden;
        }
        
        .card .table-responsive::-webkit-scrollbar {
            display: none;
        }
        
        .card .table-responsive {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="sidebar-content">
                        <div class="sidebar-brand">
                            <i class="fas fa-graduation-cap"></i>
                            <h5>Sistem PKL</h5>
                        </div>
                        
                        <nav class="nav flex-column">
                            <a class="nav-link" href="index.php">
                                <i class="fas fa-tachometer-alt"></i>Dashboard
                            </a>
                            <a class="nav-link" href="biodata.php">
                                <i class="fas fa-user"></i>Biodata Anggota
                            </a>
                            <a class="nav-link active" href="daftar_hadir.php">
                                <i class="fas fa-calendar-check"></i>Daftar Hadir
                            </a>
                            <a class="nav-link" href="kegiatan.php">
                                <i class="fas fa-tasks"></i>Kegiatan
                            </a>
                            <a class="nav-link" href="laporan.php">
                                <i class="fas fa-file-alt"></i>Laporan Kegiatan
                            </a>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <a class="nav-link" href="users.php">
                                <i class="fas fa-users-cog"></i>Manajemen User
                            </a>
                            <?php endif; ?>
                        </nav>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-0">
                <div class="main-content">
                    <!-- Navbar -->
                    <nav class="navbar navbar-expand-lg">
                        <div class="container-fluid">
                            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h4 class="mb-0 navbar-brand">Daftar Hadir</h4>
                            <div class="navbar-nav ms-auto">
                                <div class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle me-2"></i><?php echo $_SESSION['username']; ?>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Content -->
                    <div class="content-wrapper">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo strpos($message, 'berhasil') !== false ? 'success' : 'danger'; ?>" role="alert">
                                <i class="fas fa-<?php echo strpos($message, 'berhasil') !== false ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($action == 'list'): ?>
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-calendar-check me-2"></i>Daftar Hadir
                                    </h5>
                                    <div class="date-filter">
                                        <form class="d-flex gap-2">
                                            <input type="date" class="form-control" name="tanggal" value="<?php echo $tanggal_filter; ?>" onchange="this.form.submit()">
                                            <a href="?action=add" class="btn btn-primary">
                                                <i class="fas fa-plus me-2"></i>Tambah Absen
                                            </a>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($daftar_hadir)): ?>
                                        <div class="empty-state">
                                            <i class="fas fa-calendar-times"></i>
                                            <h5>Belum ada data kehadiran</h5>
                                            <p>Untuk tanggal <?php echo date('d/m/Y', strtotime($tanggal_filter)); ?></p>
                                            <a href="?action=add" class="btn btn-primary">
                                                <i class="fas fa-plus me-2"></i>Tambah Absen Pertama
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama</th>
                                                        <th>NIM</th>
                                                        <th>Tanggal</th>
                                                        <th>Waktu Masuk</th>
                                                        <th>Waktu Keluar</th>
                                                        <th>Status</th>
                                                        <th>Keterangan</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($daftar_hadir as $index => $hadir): ?>
                                                    <tr>
                                                        <td><?php echo $index + 1; ?></td>
                                                        <td><strong><?php echo $hadir['nama']; ?></strong></td>
                                                        <td><?php echo $hadir['nim']; ?></td>
                                                        <td><?php echo date('d/m/Y', strtotime($hadir['tanggal'])); ?></td>
                                                        <td><?php echo $hadir['waktu_masuk'] ?: '-'; ?></td>
                                                        <td><?php echo $hadir['waktu_keluar'] ?: '-'; ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php echo $hadir['status'] == 'hadir' ? 'success' : ($hadir['status'] == 'sakit' ? 'warning' : 'danger'); ?>">
                                                                <?php echo ucfirst($hadir['status']); ?>
                                                            </span>
                                                        </td>
                                                        <td><?php echo $hadir['keterangan'] ?: '-'; ?></td>
                                                        <td>
                                                            <div class="action-buttons">
                                                                <a href="?action=edit&id=<?php echo $hadir['id']; ?>" class="btn btn-warning btn-sm">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <a href="?delete=<?php echo $hadir['id']; ?>" class="btn btn-danger btn-sm" 
                                                                   onclick="return confirm('Yakin ingin menghapus data kehadiran ini?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-<?php echo $action == 'add' ? 'plus' : 'edit'; ?> me-2"></i>
                                        <?php echo $action == 'add' ? 'Tambah Absen' : 'Edit Absen'; ?>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <?php if ($action == 'edit'): ?>
                                            <input type="hidden" name="id" value="<?php echo $edit_hadir['id']; ?>">
                                        <?php endif; ?>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="anggota_id" class="form-label">Anggota</label>
                                                <select class="form-control" id="anggota_id" name="anggota_id" <?php echo $action == 'edit' ? 'disabled' : 'required'; ?>>
                                                    <option value="">Pilih Anggota</option>
                                                    <?php foreach ($anggota_list as $anggota): ?>
                                                        <option value="<?php echo $anggota['id']; ?>" 
                                                                <?php echo ($edit_hadir && $edit_hadir['anggota_id'] == $anggota['id']) ? 'selected' : ''; ?>>
                                                            <?php echo $anggota['nama'] . ' - ' . $anggota['nim']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php if ($action == 'edit'): ?>
                                                    <input type="hidden" name="anggota_id" value="<?php echo $edit_hadir['anggota_id']; ?>">
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="tanggal" class="form-label">Tanggal</label>
                                                <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                                       value="<?php echo $edit_hadir ? $edit_hadir['tanggal'] : date('Y-m-d'); ?>" 
                                                       <?php echo $action == 'edit' ? 'readonly' : 'required'; ?>>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="waktu_masuk" class="form-label">Waktu Masuk</label>
                                                <input type="time" class="form-control" id="waktu_masuk" name="waktu_masuk" 
                                                       value="<?php echo $edit_hadir ? $edit_hadir['waktu_masuk'] : ''; ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="waktu_keluar" class="form-label">Waktu Keluar</label>
                                                <input type="time" class="form-control" id="waktu_keluar" name="waktu_keluar" 
                                                       value="<?php echo $edit_hadir ? $edit_hadir['waktu_keluar'] : ''; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-control" id="status" name="status" required>
                                                    <option value="hadir" <?php echo ($edit_hadir && $edit_hadir['status'] == 'hadir') ? 'selected' : ''; ?>>Hadir</option>
                                                    <option value="sakit" <?php echo ($edit_hadir && $edit_hadir['status'] == 'sakit') ? 'selected' : ''; ?>>Sakit</option>
                                                    <option value="izin" <?php echo ($edit_hadir && $edit_hadir['status'] == 'izin') ? 'selected' : ''; ?>>Izin</option>
                                                    <option value="alpha" <?php echo ($edit_hadir && $edit_hadir['status'] == 'alpha') ? 'selected' : ''; ?>>Alpha</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                <input type="text" class="form-control" id="keterangan" name="keterangan" 
                                                       value="<?php echo $edit_hadir ? $edit_hadir['keterangan'] : ''; ?>" 
                                                       placeholder="Keterangan tambahan (opsional)">
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i>
                                                <?php echo $action == 'add' ? 'Simpan' : 'Update'; ?>
                                            </button>
                                            <a href="?action=list" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left me-2"></i>Kembali
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile menu functionality
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const sidebar = document.querySelector('.sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        mobileMenuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });
        
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
        
        // Add hover effects to buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                if (!this.classList.contains('btn-sm')) {
                    this.style.transform = 'translateY(-2px) scale(1.02)';
                }
            });
            
            btn.addEventListener('mouseleave', function() {
                if (!this.classList.contains('btn-sm')) {
                    this.style.transform = 'translateY(0) scale(1)';
                }
            });
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html> 