<!-- File: page/detail_artikel.php -->
<?php
// Ambil ID dari URL
 $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Query untuk mengambil data artikel berdasarkan ID
 $query = "SELECT * FROM artikel WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $artikel = mysqli_fetch_assoc($result);

// Cek apakah data ditemukan
if (!$artikel) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data artikel tidak ditemukan.</div></div>";
    exit();
}
?>

<div class="container mt-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=artikel">Artikel</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($artikel['judul']); ?></li>
        </ol>
    </nav>

    <!-- Artikel Utama -->
    <article class="mb-5">
        <!-- Judul dan Meta Informasi -->
        <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($artikel['judul']); ?></h1>
        <p class="text-muted mb-4">
            <i class="bi bi-person-fill"></i> Penulis: <strong><?php echo htmlspecialchars($artikel['penulis']); ?></strong> | 
            <i class="bi bi-calendar3"></i> <?php echo date('l, d F Y', strtotime($artikel['tanggal'])); ?>
        </p>

        <!-- Isi Artikel Lengkap -->
        <div class="content fs-5" style="text-align: justify;">
            <?php echo nl2br(htmlspecialchars($artikel['konten'])); ?>
        </div>
    </article>

    <hr>
    <!-- Tombol Kembali -->
    <a href="index.php?page=artikel" class="btn btn-secondary mt-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Artikel
    </a>
</div>