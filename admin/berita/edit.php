<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
$active_menu = 'berita';
include "../../koneksi.php";

 $id = $_GET['id'];
 $query = "SELECT * FROM berita WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $berita = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $gambar_lama = mysqli_real_escape_string($koneksi, $_POST['gambar_lama']);
    $gambar = $gambar_lama;

    if ($_FILES['gambar']['error'] == 0) {
        $nama_file = $_FILES['gambar']['name'];
        $source = $_FILES['gambar']['tmp_name'];
        $folder = '../../assets/images/';

        if ($gambar_lama && file_exists($folder . $gambar_lama)) {
            unlink($folder . $gambar_lama);
        }

        move_uploaded_file($source, $folder . $nama_file);
        $gambar = $nama_file;
    }

    $query = "UPDATE berita SET judul='$judul', isi='$isi', gambar='$gambar' WHERE id=$id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Berita</h1>
    </div>

    <form action="edit.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Berita</label>
            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($berita['judul']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label">Isi Berita</label>
            <textarea class="form-control" id="isi" name="isi" rows="10" required><?php echo htmlspecialchars($berita['isi']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Ganti Gambar</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
            <input type="hidden" name="gambar_lama" value="<?php echo $berita['gambar']; ?>">
        </div>
        <div class="mb-3">
            <img src="../../assets/images/<?php echo $berita['gambar']; ?>" width="150" class="img-thumbnail" alt="Gambar Saat Ini">
        </div>
        <button type="submit" name="update" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Update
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