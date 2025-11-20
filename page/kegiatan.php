<!-- File: page/kegiatan.php -->
<div class="row">
    <!-- Konten Utama -->
    <div class="col-lg-8">
        <h4 class="border-bottom pb-2 mb-4">Agenda & Kegiatan</h4>
        <?php
        $query = "SELECT * FROM kegiatan ORDER BY tanggal DESC";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($kegiatan = mysqli_fetch_assoc($result)) {
                $badge_class = (strtotime($kegiatan['tanggal']) >= time()) ? 'bg-success' : 'bg-secondary';
                $status_text = (strtotime($kegiatan['tanggal']) >= time()) ? 'Akan Datang' : 'Selesai';
        ?>
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title"><?php echo htmlspecialchars($kegiatan['kegiatan']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($kegiatan['deskripsi']); ?></p>
                                <small class="text-muted"><i class="bi bi-calendar3"></i> <?php echo date('l, d F Y', strtotime($kegiatan['tanggal'])); ?></small>
                            </div>
                            <span class="badge <?php echo $badge_class; ?>"><?php echo $status_text; ?></span>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<div class='alert alert-info'>Belum ada agenda kegiatan.</div>";
        }
        ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Kegiatan Mendatang</h5>
                <p class="card-text">Jangan lewatkan kegiatan-kegiatan penting sekolah kita. Tetap update dengan melihat agenda terbaru.</p>
            </div>
        </div>
    </div>
</div>