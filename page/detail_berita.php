<!-- File: page/detail_berita.php -->
<?php
// Ambil ID dari URL. Pastikan ID adalah angka untuk keamanan.
 $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Query untuk mengambil data berita berdasarkan ID
 $query = "SELECT * FROM berita WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $berita = mysqli_fetch_assoc($result);

// Cek apakah data ditemukan. Jika tidak, tampilkan pesan error.
if (!$berita) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data berita tidak ditemukan.</div></div>";
    exit();
}
?>

<div class="container mt-4">
    <!-- Breadcrumb untuk navigasi -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=berita">Berita</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($berita['judul']); ?></li>
        </ol>
    </nav>

    <!-- Artikel Utama -->
    <article class="mb-5">
        <!-- Gambar Utama -->
        <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($berita['judul']); ?></h1>
        <img src="assets/images/<?php echo htmlspecialchars($berita['gambar']); ?>" class="img-fluid rounded mb-4 shadow" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
        
        <!-- Judul dan Meta Informasi -->
        
        <p class="text-muted mb-4">
            <i class="bi bi-calendar3"></i> Dipublikasikan pada: <strong><?php echo date('l, d F Y', strtotime($berita['tanggal'])); ?></strong>
        </p>

        <!-- Isi Berita Lengkap -->
        <div class="content fs-5" style="text-align: justify;">
            <?php 
            // nl2br() untuk mengubah baris baru (\n) menjadi tag <br> agar paragraf tetap terlihat
            echo nl2br(htmlspecialchars($berita['isi'])); 
            ?>
        </div>
    </article>

    <hr>
    <!-- Tombol Kembali -->
    <a href="index.php?page=berita" class="btn btn-secondary mt-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Berita
    </a>
</div>