<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
$active_menu = 'artikel';
include "../../koneksi.php";

 $id = $_GET['id'];
 $query = "SELECT * FROM artikel WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $artikel = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $konten = mysqli_real_escape_string($koneksi, $_POST['konten']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);

    $query = "UPDATE artikel SET judul='$judul', konten='$konten', penulis='$penulis' WHERE id=$id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Artikel</h1>
    </div>

    <form action="edit.php?id=<?php echo $id; ?>" method="post">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Artikel</label>
            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($artikel['judul']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" class="form-control" id="penulis" name="penulis" value="<?php echo htmlspecialchars($artikel['penulis']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="konten" class="form-label">Isi Artikel</label>
            <textarea class="form-control" id="konten" name="konten" rows="12" required><?php echo htmlspecialchars($artikel['konten']); ?></textarea>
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