<!-- File: page/berita.php -->
<div class="row">
    <!-- Konten Utama -->
    <div class="col-lg-8">
        <h4 class="border-bottom pb-2 mb-4">Arsip Berita</h4>
        <?php
        $query = "SELECT * FROM berita ORDER BY tanggal DESC";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($berita = mysqli_fetch_assoc($result)) {
        ?>
                <div class="card mb-4 shadow-sm">
                        <div class="row g-0"><div class="card-body">
                            <div class="col-md-4">
                                <img src="assets/images/<?php echo htmlspecialchars($berita['gambar']); ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="...">
                           
                                    <!-- Judul sekarang hanya teks, tanpa link -->
                                    <h5 class="card-title"><?php echo htmlspecialchars($berita['judul']); ?></h5>
                                    <p class="card-text"><?php echo substr(htmlspecialchars($berita['isi']), 0, 150); ?>...</p>
                                    <p class="card-text"><small class="text-muted"><i class="bi bi-calendar3"></i> <?php echo date('d F Y', strtotime($berita['tanggal'])); ?></small></p>
                                </div>
                            </div>
                        </div>
                        <!-- Tambahkan card-footer untuk menempatkan tombol -->
                        <div class="card-footer bg-transparent border-top-0">
                            <a href="index.php?page=detail_berita&id=<?php echo $berita['id']; ?>" class="btn btn-primary btn-sm">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
        <?php
            }
        } else {
            echo "<div class='alert alert-info'>Belum ada berita yang dipublikasikan.</div>";
        }
        ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Widget Kategori -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Kategori</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="#" class="text-decoration-none">Pengumuman (5)</a></li>
                    <li class="list-group-item"><a href="#" class="text-decoration-none">Prestasi (3)</a></li>
                    <li class="list-group-item"><a href="#" class="text-decoration-none">Kegiatan (10)</a></li>
                </ul>
            </div>
        </div>

        <!-- Widget Berita Populer (Static) -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Berita Populer</h5>
                <!-- Anda bisa mengisi ini dengan query database untuk berita paling banyak dilihat -->
                <p class="card-text">1. <a href="#">Juara 1 Olimpiade Sains</a></p>
                <p class="card-text">2. <a href="#">Peresmian Lab Komputer Baru</a></p>
                <p class="card-text">3. <a href="#">Study Tour ke Yogyakarta</a></p>
            </div>
        </div>
    </div>
</div>