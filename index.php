<!-- File: index.php (Perbarui bagian <style> dan panggil footer) -->
<?php
session_start();
include "koneksi.php";

 $page = isset($_GET['page']) ? $_GET['page'] : 'home';
 $file = __DIR__ . "/page/" . $page . ".php";
if (!file_exists($file)) {
    $file = __DIR__ . "/page/404.php";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website MI PSM Sidorejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    :root {
        --primary-color: #003d82;
        --secondary-color: #6c757d;
        --accent-color: #ffc107;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar {
        background: linear-gradient(135deg, var(--primary-color), #0056b3) !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        padding: 1rem 0;
        transition: all 0.3s ease;
    }
    .navbar-brand, .nav-link {
        font-weight: 500;
        color: rgba(255,255,255,0.9) !important;
        transition: color 0.3s;
    }
    .nav-link:hover {
        color: var(--accent-color) !important;
    }
    
    /* ==================== TAMBAHKAN CSS INI ==================== */
    .nav-link.active {
        color: var(--accent-color) !important; /* Warna kuning saat aktif */
        font-weight: 600; /* Membuat teks lebih tebal */
    }
    /* =========================================================== */

    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border: none;
    }
    
</style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container my-5">
    <?php include $file; ?>
</div>

<!-- Panggil footer baru -->
<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>