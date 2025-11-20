<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
$active_menu = 'pengumuman';
include "../../koneksi.php";

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = !empty($_POST['tanggal_selesai']) ? "'".$_POST['tanggal_selesai']."'" : "NULL";
    $prioritas = $_POST['prioritas'];
    $gambar = ''; 

    if ($_FILES['gambar']['error'] == 0) {
        $nama_file = $_FILES['gambar']['name'];
        $ukuran_file = $_FILES['gambar']['size'];
        $tipe_file = $_FILES['gambar']['type'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($tipe_file, $allowed_types)) {
            $nama_file_unik = time() . "-" . basename($nama_file);
            $target_dir = "../../assets/images/" . $nama_file_unik;
            
            if (move_uploaded_file($tmp_file, $target_dir)) {
                $gambar = $nama_file_unik;
            }
        }
    }

    $query = "INSERT INTO pengumuman (judul, isi, tanggal_mulai, tanggal_selesai, prioritas, gambar) VALUES ('$judul', '$isi', '$tanggal_mulai', $tanggal_selesai, '$prioritas', '$gambar')";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
 $page_title = "Tambah Pengumuman Baru";
 $active_menu = 'pengumuman';
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Pengumuman Baru</h1>
    </div>

    <form action="tambah.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Pengumuman</label>
            <input type="text" class="form-control" id="judul" name="judul" required>
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label">Isi Pengumuman</label>
            <textarea class="form-control" id="isi" name="isi" rows="10" required></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tanggal_mulai" class="form-label">Tanggal Mulai Tayang</label>
                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="tanggal_selesai" class="form-label">Tanggal Selesai (Opsional)</label>
                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai">
                <small class="form-text text-muted">Kosongkan jika pengumuman selalu aktif.</small>
            </div>
        </div>
        <div class="mb-3">
            <label for="prioritas" class="form-label">Prioritas</label>
            <select class="form-select" id="prioritas" name="prioritas">
                <option value="normal">Normal</option>
                <option value="tinggi">Tinggi</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar (Opsional)</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            <small class="form-text text-muted">Pilih gambar untuk memperjelas pengumuman.</small>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">
            <i class="bi bi-check-circle"></i> Simpan
        </button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</main>

<script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const body = document.body;

    toggleBtn.addEventListener('click', function() {
        body.classList.toggle('sidebar-collapsed');
    });
</script>

<?php include "../includes/footer.php"; ?>