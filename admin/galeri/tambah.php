<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
$active_menu = 'galeri';
include "../../koneksi.php";

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    if ($_FILES['foto']['error'] == 0) {
        $nama_file = $_FILES['foto']['name'];
        $source = $_FILES['foto']['tmp_name'];
        $folder = '../../assets/images/';
        move_uploaded_file($source, $folder . $nama_file);
        mysqli_query($koneksi, "INSERT INTO galeri (judul, foto, tanggal) VALUES ('$judul', '$nama_file', NOW())");
    }
    header("Location: index.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Foto Baru</h1>
    </div>
    <form action="tambah.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Foto</label>
            <input type="text" class="form-control" id="judul" name="judul" required>
        </div>
        <div class="mb-3">
            <label for="foto" class="form-label">Pilih Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">
            <i class="bi bi-upload"></i> Unggah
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