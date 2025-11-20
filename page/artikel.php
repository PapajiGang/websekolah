<!-- File: page/artikel.php -->
<div class="row">
    <!-- Konten Utama -->
    <div class="col-lg-8">
        <h4 class="border-bottom pb-2 mb-4">Arsip Artikel</h4>
        <?php
        $query = "SELECT * FROM artikel ORDER BY tanggal DESC";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($artikel = mysqli_fetch_assoc($result)) {
        ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <!-- Judul sekarang hanya teks, tanpa link -->
                    <h5 class="card-title"><?php echo htmlspecialchars($artikel['judul']); ?></h5>
                    <p class="card-text"><?php echo substr(htmlspecialchars($artikel['konten']), 0, 150); ?>...</p>
                    <p class="card-text"><small class="text-muted"><i class="bi bi-person-fill"></i> <?php echo htmlspecialchars($artikel['penulis']); ?> | <i class="bi bi-calendar3"></i> <?php echo date('d F Y', strtotime($artikel['tanggal'])); ?></small></p>
                </div>
                <!-- Tambahkan card-footer untuk menempatkan tombol -->
                <div class="card-footer bg-transparent border-top-0">
                    <a href="index.php?page=detail_artikel&id=<?php echo $artikel['id']; ?>" class="btn btn-primary btn-sm">
                        Baca Selengkapnya
                    </a>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<div class='alert alert-info'>Belum ada artikel yang dipublikasikan.</div>";
        }
        ?>
    </div>

    <!-- Sidebar (Sama seperti di halaman berita) -->
    <div class="col-lg-4">
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Tentang Artikel</h5>
                <p class="card-text">Artikel di halaman ini adalah karya dari siswa, guru, dan tenaga kependidikan MI PSM Sidorejo.</p>
            </div>
        </div>
    </div>
</div>