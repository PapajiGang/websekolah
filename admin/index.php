<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MI PSM Sidorejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background-color: #212529;
            padding-top: 20px;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar .brand {
            color: #fff;
            font-size: 1.5rem;
            font-weight: bold;
            padding: 0 20px 20px;
            border-bottom: 1px solid #495057;
            margin-bottom: 20px;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 20px;
            border-radius: 5px;
            margin: 5px 15px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: #0d6efd;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #0d6efd;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .top-bar {
            background-color: #fff;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card {
            border-left: 4px solid;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.075);
        }
        .stat-card.primary { border-left-color: #0d6efd; }
        .stat-card.success { border-left-color: #198754; }
        .stat-card.info { border-left-color: #0dcaf0; }
        .stat-card.warning { border-left-color: #ffc107; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <i class="bi bi-speedometer2"></i> Admin Panel
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="index.php">
                    <i class="bi bi-house-door-fill me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="berita/index.php">
                    <i class="bi bi-newspaper me-2"></i> Kelola Berita
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="artikel/index.php">
                    <i class="bi bi-file-text me-2"></i> Kelola Artikel
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="galeri/index.php">
                    <i class="bi bi-images me-2"></i> Kelola Galeri
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="pengumuman/index.php">
                    <i class="bi bi-megaphone-fill me-2"></i> Kelola Pengumuman
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="kegiatan/index.php">
                    <i class="bi bi-calendar-event me-2"></i> Kelola Kegiatan
                </a>
            </li>
        </ul>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h4 class="mb-0">Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h4>
            <div>
                <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye"></i> Lihat Website
                </a>
                <a href="logout.php" class="btn btn-sm btn-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card primary">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="text-uppercase text-muted mb-0">Berita</h5>
                                <span class="h2 fw-bold">
                                    <?php $count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM berita"); $row = mysqli_fetch_assoc($count); echo $row['total']; ?>
                                </span>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-newspaper fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card success">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="text-uppercase text-muted mb-0">Artikel</h5>
                                <span class="h2 fw-bold">
                                    <?php $count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM artikel"); $row = mysqli_fetch_assoc($count); echo $row['total']; ?>
                                </span>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-file-text fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card info">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="text-uppercase text-muted mb-0">Galeri</h5>
                                <span class="h2 fw-bold">
                                    <?php $count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM galeri"); $row = mysqli_fetch_assoc($count); echo $row['total']; ?>
                                </span>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-images fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card warning">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="text-uppercase text-muted mb-0">Kegiatan</h5>
                                <span class="h2 fw-bold">
                                    <?php $count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kegiatan"); $row = mysqli_fetch_assoc($count); echo $row['total']; ?>
                                </span>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-calendar-event fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card warning">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="text-uppercase text-muted mb-0">PENGUMUMAN</h5>
                                <span class="h2 fw-bold">
                                    <?php $count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengumuman"); $row = mysqli_fetch_assoc($count); echo $row['total']; ?>
                                </span>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-megaphone-fill fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>