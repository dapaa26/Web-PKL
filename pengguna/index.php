<?php
require_once '../config/controller.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$anggota = $controller->getAllAnggota();
$kegiatan = $controller->getAllKegiatan();
$daftar_hadir_hari_ini = $controller->getDaftarHadir(date('Y-m-d'));
$laporan_kegiatan = $controller->getLaporanKegiatan();

$total_anggota = count($anggota);
$total_kegiatan = count($kegiatan);
$total_hadir_hari_ini = count($daftar_hadir_hari_ini);
$total_laporan = count($laporan_kegiatan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen PKL</title>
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
            color: #667eea;
        }
        
        .content-wrapper {
            padding: 0 2rem 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card-2::before {
            background: linear-gradient(90deg, #11998e, #38ef7d);
        }
        
        .stat-card-3::before {
            background: linear-gradient(90deg, #ff9a9e, #fecfef);
        }
        
        .stat-card-4::before {
            background: linear-gradient(90deg, #a8edea, #fed6e3);
        }
        
        .stat-card .card-body {
            padding: 2rem;
        }
        
        .stat-card .card-title {
            color: #6c757d;
            font-weight: 500;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }
        
        .stat-card h2 {
            color: #495057;
            font-weight: 700;
            margin-bottom: 0;
            font-size: 2.5rem;
        }
        
        .stat-card i {
            color: #ff6b9d;
            opacity: 0.8;
        }
        
        .stat-card-2 i {
            color: #ff6b9d;
        }
        
        .stat-card-3 i {
            color: #ff6b9d;
        }
        
        .stat-card-4 i {
            color: #ff6b9d;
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
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border: none;
            font-weight: 600;
            color: #495057;
            padding: 1rem 0.75rem;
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
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .quick-action-btn {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            border: none;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: white;
            display: block;
            text-align: center;
        }
        
        .quick-action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .quick-action-btn.success {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        }
        
        .quick-action-btn.info {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        }
        
        .quick-action-btn.warning {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        }
        
        .activity-item {
            padding: 1rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-item:hover {
            background: rgba(255, 107, 157, 0.08);
            border-radius: 10px;
            padding-left: 1rem;
            padding-right: 1rem;
            margin-left: -1rem;
            margin-right: -1rem;
        }
        
        .activity-item h6 {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .activity-item small {
            color: #6c757d;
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
            
            .stat-card .card-body {
                padding: 1.5rem;
            }
            
            .stat-card h2 {
                font-size: 2rem;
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
        
        .stat-card,
        .card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        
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
        
        /* Hide scrollbar for table-responsive in Daftar Hadir Hari Ini */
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
                            <a class="nav-link active" href="index.php">
                                <i class="fas fa-tachometer-alt"></i>Dashboard
                            </a>
                            <a class="nav-link" href="biodata.php">
                                <i class="fas fa-user"></i>Biodata Anggota
                            </a>
                            <a class="nav-link" href="daftar_hadir.php">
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
                            <h4 class="mb-0 navbar-brand">Dashboard</h4>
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
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title">Total Anggota</h6>
                                                <h2 class="mb-0"><?php echo $total_anggota; ?></h2>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-users fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card stat-card stat-card-2">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title">Total Kegiatan</h6>
                                                <h2 class="mb-0"><?php echo $total_kegiatan; ?></h2>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-tasks fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card stat-card stat-card-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title">Hadir Hari Ini</h6>
                                                <h2 class="mb-0"><?php echo $total_hadir_hari_ini; ?></h2>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-calendar-check fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card stat-card stat-card-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title">Total Laporan</h6>
                                                <h2 class="mb-0"><?php echo $total_laporan; ?></h2>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-file-alt fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recent Activities -->
                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-calendar-check me-2"></i>Daftar Hadir Hari Ini
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if (empty($daftar_hadir_hari_ini)): ?>
                                            <p class="text-muted text-center py-4">
                                                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                                Belum ada data kehadiran hari ini.
                                            </p>
                                        <?php else: ?>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Nama</th>
                                                            <th>Status</th>
                                                            <th>Waktu</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach (array_slice($daftar_hadir_hari_ini, 0, 5) as $hadir): ?>
                                                        <tr>
                                                            <td><strong><?php echo $hadir['nama']; ?></strong></td>
                                                            <td>
                                                                <span class="badge bg-<?php echo $hadir['status'] == 'hadir' ? 'success' : ($hadir['status'] == 'sakit' ? 'warning' : 'danger'); ?>">
                                                                    <?php echo ucfirst($hadir['status']); ?>
                                                                </span>
                                                            </td>
                                                            <td><?php echo $hadir['waktu_masuk'] ?: '-'; ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-tasks me-2"></i>Kegiatan Terbaru
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if (empty($kegiatan)): ?>
                                            <p class="text-muted text-center py-4">
                                                <i class="fas fa-clipboard-list fa-2x mb-3 d-block"></i>
                                                Belum ada kegiatan yang dijadwalkan.
                                            </p>
                                        <?php else: ?>
                                            <?php foreach (array_slice($kegiatan, 0, 5) as $keg): ?>
                                            <div class="activity-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="mb-1"><?php echo $keg['nama_kegiatan']; ?></h6>
                                                        <small class="text-muted">
                                                            <i class="fas fa-calendar me-1"></i>
                                                            <?php echo date('d/m/Y', strtotime($keg['tanggal_mulai'])); ?> - 
                                                            <?php echo date('d/m/Y', strtotime($keg['tanggal_selesai'])); ?>
                                                        </small>
                                                    </div>
                                                    <span class="badge bg-<?php echo $keg['status'] == 'selesai' ? 'success' : ($keg['status'] == 'berlangsung' ? 'primary' : 'secondary'); ?>">
                                                        <?php echo ucfirst($keg['status']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-bolt me-2"></i>Aksi Cepat
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <a href="biodata.php?action=add" class="quick-action-btn">
                                                    <i class="fas fa-user-plus me-2"></i>Tambah Anggota
                                                </a>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <a href="daftar_hadir.php?action=add" class="quick-action-btn success">
                                                    <i class="fas fa-calendar-plus me-2"></i>Absen Hari Ini
                                                </a>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <a href="kegiatan.php?action=add" class="quick-action-btn info">
                                                    <i class="fas fa-plus me-2"></i>Tambah Kegiatan
                                                </a>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <a href="laporan.php?action=add" class="quick-action-btn warning">
                                                    <i class="fas fa-file-plus me-2"></i>Buat Laporan
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
        
        // Add hover effects to quick action buttons
        document.querySelectorAll('.quick-action-btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
        
        // Add click animation to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
                setTimeout(() => {
                    this.style.transform = 'translateY(-8px)';
                }, 150);
            });
        });
    </script>
</body>
</html>
