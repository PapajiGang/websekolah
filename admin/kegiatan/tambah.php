<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
$active_menu = 'kegiatan';
include "../../koneksi.php";

if (isset($_POST['simpan'])) {
    $kegiatan = mysqli_real_escape_string($koneksi, $_POST['kegiatan']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $query = "INSERT INTO kegiatan (kegiatan, tanggal, deskripsi) VALUES ('$nama_kegiatan', '$tanggal', '$deskripsi')";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Kegiatan Baru</h1>
    </div>

    <form action="tambah.php" method="post">
        <div class="mb-3">
            <label for="kegiatan" class="form-label">Nama Kegiatan</label>
            <input type="text" class="form-control" id="kegiatan" name="kegiatan" required>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Kegiatan</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="6" required></textarea>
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