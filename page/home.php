<!-- File: page/home.php (Ganti seluruh isinya) -->

<!-- Hero Section dengan Carousel -->
<div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="assets/pack/1.jpg" class="d-block w-100" alt="Gambar 1">
        </div>
        <div class="carousel-item">
            <img src="assets/pack/2.jpg" class="d-block w-100" alt="Gambar 2">
        </div>
        <div class="carousel-item">
            <img src="assets/pack/3.jpg" class="d-block w-100" alt="Gambar 3">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Konten Utama dan Sidebar -->
<div class="row">
    <!-- Kolom Kiri: Tulisan Terbaru -->
    <div class="col-lg-8">
        <h4 class="border-bottom pb-2 mb-4">Tulisan Terbaru</h4>
        <?php
        // Query untuk mengambil berita dan artikel, digabungkan
        $query = "SELECT id, judul, isi, gambar, tanggal, 'Berita' as kategori FROM berita
                  UNION
                  SELECT id, judul, konten as isi, '' as gambar, tanggal, 'Artikel' as kategori FROM artikel
                  ORDER BY tanggal DESC LIMIT 6";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($post = mysqli_fetch_assoc($result)) {
                // Tentukan sumber gambar. Jika tidak ada gambar (artikel), pakai placeholder.
                $gambar_source = !empty($post['gambar']) ? "assets/images/" . htmlspecialchars($post['gambar']) : "https://via.placeholder.com/300x180.png?text=Artikel";
        ?>
                <div class="card mb-4 shadow-sm">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="<?php echo $gambar_source; ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="...">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($post['kategori']); ?></span>
                                <h5 class="card-title">
                                    <a href="index.php?page=detail_<?php echo strtolower($post['kategori']); ?>&id=<?php echo $post['id']; ?>" class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($post['judul']); ?>
                                    </a>
                                </h5>
                                <p class="card-text"><?php echo substr(htmlspecialchars($post['isi']), 0, 150); ?>...</p>
                                <p class="card-text"><small class="text-muted"><i class="bi bi-calendar3"></i> <?php echo date('d F Y', strtotime($post['tanggal'])); ?></small></p>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<p>Belum ada tulisan terbaru.</p>";
        }
        ?>
    </div>

    <!-- Kolom Kanan: Sidebar -->
    <div class="col-lg-4">
        <!-- Widget Tentang -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Tentang</h5>
                <p class="card-text">Madrasah Ibtidaiyah PSM Sidorejo merupakan lembaga pendidikan dasar Islam yang berkomitmen memberikan......</p>
                <a href="index.php?page=tentang" class="btn btn-sm btn-primary">Selengkapnya</a>
            </div>
        </div>

        <!-- Widget Berlangganan -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Berlangganan</h5>
                <p class="card-text">Dapatkan update terbaru langsung di inbox Anda.</p>
                <form method="post" action="#">
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Masukkan email Anda" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Berlangganan</button>
                </form>
            </div>
        </div>
    </div>
</div>