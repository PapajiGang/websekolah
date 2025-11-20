<!-- File: page/pengumuman.php -->
<div class="container mt-4">
    <h1 class="mb-4">Pengumuman</h1>
    <p class="lead">Informasi dan pengumuman penting dari MI PSM Sidorejo.</p>

    <div class="row">
        <?php
        // Query untuk mengambil pengumuman yang masih aktif
        // Aktif jika tanggal selesai kosong atau belum lewat dari hari ini
        // Diurutkan berdasarkan prioritas (tinggi dulu), lalu tanggal pembuatan terbaru
        $query = "SELECT * FROM pengumuman WHERE (tanggal_selesai IS NULL OR tanggal_selesai >= CURDATE()) ORDER BY prioritas DESC, created_at DESC";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($pengumuman = mysqli_fetch_assoc($result)) {
                // Tentukan kelas CSS untuk menandai prioritas tinggi
                $priority_class = ($pengumuman['prioritas'] == 'tinggi') ? 'border-start border-danger border-4' : '';
        ?>
                <div class="col-lg-8 col-md-10 mb-4">
                    <div class="card shadow-sm h-100 <?php echo $priority_class; ?>">
                        <div class="row g-0">
                            <!-- Kolom Gambar -->
                            <div class="col-md-4">
                                <?php if (!empty($pengumuman['gambar'])): ?>
                                    <img src="assets/images/<?php echo htmlspecialchars($pengumuman['gambar']); ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="Gambar Pengumuman">
                                <?php else: ?>
                                    <!-- Placeholder jika tidak ada gambar -->
                                    <img src="https://via.placeholder.com/300x200.png?text=Tidak+Ada+Gambar" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="Tidak Ada Gambar">
                                <?php endif; ?>
                            </div>
                            <!-- Kolom Teks -->
                            <div class="col-md-8">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <i class="bi bi-megaphone-fill"></i> <?php echo htmlspecialchars($pengumuman['judul']); ?>
                                        <?php if ($pengumuman['prioritas'] == 'tinggi') echo '<span class="badge bg-danger ms-2">Penting</span>'; ?>
                                    </h5>
                                    <div class="content">
                                        <?php echo nl2br(htmlspecialchars($pengumuman['isi'])); ?>
                                    </div>
                                    <small class="text-muted mt-auto">
                                        <i class="bi bi-calendar3"></i> Diterbitkan pada: <strong><?php echo date('l, d F Y', strtotime($pengumuman['created_at'])); ?></strong>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            // Tampilkan pesan jika tidak ada pengumuman aktif
            echo "<div class='col-12'><div class='alert alert-info'>Tidak ada pengumuman aktif saat ini.</div></div>";
        }
        ?>
    </div>
</div>