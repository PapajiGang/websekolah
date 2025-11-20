<!-- File: page/hubungi_kami.php -->
<?php
// Inisialisasi variabel pesan
$success_message = '';
$error_message   = '';

// Proses jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil dan bersihkan data dari form
    $nama  = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));
    $url   = htmlspecialchars(trim($_POST['url']));
    $pesan = htmlspecialchars(trim($_POST['pesan']));

    // Validasi sederhana
    if (empty($nama) || empty($email) || empty($pesan)) {
        $error_message = "Nama, Email, dan Pesan wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format email tidak valid!";
    } else {
        // Jika valid, simpan ke database
        $query = "INSERT INTO buku_tamu (nama, email, url, pesan) 
                  VALUES ('$nama', '$email', '$url', '$pesan')";

        if (mysqli_query($koneksi, $query)) {
            $success_message = "Pesan Anda telah berhasil dikirim! Terima kasih.";
            $_POST = array(); // Kosongkan form setelah berhasil
        } else {
            $error_message = "Terjadi kesalahan, pesan gagal dikirim. Silakan coba lagi.";
        }
    }
}
?>

<div class="container my-5">
    <div class="row">

        <!-- Kolom Kiri: Peta dan Formulir -->
        <div class="col-lg-6 mb-4">
            <h2 class="fw-bold mb-4">TENTANG KAMI</h2>

            <!-- Google Maps -->
            <iframe 
                src="https:google.com/maps/embed?pb=!1m14!1m8!1m3!1d349.3697645049435!2d111.40566634184825!3d-7.824954547131694!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e799ecacd01df63%3A0x6425669e794960ff!2sMI%20PSM%20Sidorejo!5e0!3m2!1sid!2sid!4v1763438754645!5m2!1sid!2sid" 
                width="100%" 
                height="450" 
                style="border:0; border-radius: 10px;" 
                allowfullscreen 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <!-- Card Formulir -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Hubungi Kami</h5>

                    <!-- Pesan Sukses -->
                    <?php if ($success_message): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $success_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Pesan Error -->
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?page=tentang" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="nama" 
                                name="nama" 
                                required 
                                value="<?= isset($_POST['nama']) ? $_POST['nama'] : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input 
                                type="email" 
                                class="form-control" 
                                id="email" 
                                name="email" 
                                required 
                                value="<?= isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="url" class="form-label">URL (Opsional)</label>
                            <input 
                                type="url" 
                                class="form-control" 
                                id="url" 
                                name="url" 
                                value="<?= isset($_POST['url']) ? $_POST['url'] : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea 
                                class="form-control" 
                                id="pesan" 
                                name="pesan" 
                                rows="4" 
                                required><?= isset($_POST['pesan']) ? $_POST['pesan'] : ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>

                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Profil Kepala Sekolah -->
        <div class="col-lg-6">

            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <img 
                        src="https://mipsmsidorejo.my.id/media_library/images/883a2595c7ce5619589bc5d246b3b31d.jpg" 
                        class="rounded mb-3" 
                        alt="Foto Kepala Sekolah" 
                        style="width: 300px; height: 400px; object-fit: cover;">

                    <h5 class="card-title">MOH. SAMSURI, S.Pd</h5>
                    <p class="card-text">Kepala Madrasah</p>
                    <hr>

                    <div class="row text-start">
                        <div class="col-6">
                            <h6 class="fw-bold">Tautan</h6>
                            <a href="#" class="d-block text-decoration-none">Facebook</a>
                            <a href="#" class="d-block text-decoration-none">Instagram</a>
                            <a href="#" class="d-block text-decoration-none">Youtube</a>
                        </div>

                        <div class="col-6">
                            <h6 class="fw-bold">Berlangganan</h6>
                            <p class="small text-muted">Dapatkan info terbaru dari kami.</p>

                            <form class="d-flex">
                                <input 
                                    type="email" 
                                    class="form-control form-control-sm me-2" 
                                    placeholder="Email Anda">
                                <button type="submit" class="btn btn-sm btn-primary">Go</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penjelasan Madrasah -->
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <p>
                        Madrasah Ibtidaiyah PSM Sidorejo merupakan lembaga pendidikan dasar Islam 
                        yang berkomitmen memberikan layanan pendidikan berkualitas, berkarakter, 
                        dan berakhlakul karimah. Dengan lingkungan belajar yang nyaman, 
                        guru yang berdedikasi, serta perpaduan kurikulum umum dan keagamaan, 
                        madrasah ini hadir untuk membentuk generasi yang cerdas, beriman, 
                        dan berprestasi. Kami terus berupaya meningkatkan fasilitas dan mutu 
                        pembelajaran demi memberikan pengalaman belajar terbaik bagi peserta didik.
                    </p>
                </div>
            </div>

        </div>

    </div>
</div>
