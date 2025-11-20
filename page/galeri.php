<!-- File: page/galeri.php -->
<div class="col-12">
    <h4 class="border-bottom pb-2 mb-4">Galeri Foto</h4>
    <p class="lead">Dokumentasi berbagai momen dan kegiatan di MI PSM Sidorejo.</p>
</div>

<div class="row g-3">
    <?php
    $query = "SELECT * FROM galeri ORDER BY tanggal DESC";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($foto = mysqli_fetch_assoc($result)) {
    ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <img src="assets/images/<?php echo htmlspecialchars($foto['foto']); ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($foto['judul']); ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-2">
                        <p class="card-text text-center small mb-0"><?php echo htmlspecialchars($foto['judul']); ?></p>
                    </div>
                </div>
            </div>
    <?php
        }
    } else {
        echo "<div class='col-12'><div class='alert alert-info'>Belum ada foto di galeri.</div></div>";
    }
    ?>
</div>