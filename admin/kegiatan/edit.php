<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
$active_menu = 'kegiatan';
include "../../koneksi.php";

 $id = $_GET['id'];
 $query = "SELECT * FROM kegiatan WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $kegiatan = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $kegiatan = mysqli_real_escape_string($koneksi, $_POST['kegiatan']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $query = "UPDATE kegiatan SET kegiatan='$nama_kegiatan', tanggal='$tanggal', deskripsi='$deskripsi' WHERE id=$id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Kegiatan</h1>
    </div>

    <form action="edit.php?id=<?php echo $id; ?>" method="post">
        <div class="mb-3">
            <label for="kegiatan" class="form-label">Nama Kegiatan</label>
            <input type="text" class="form-control" id="kegiatan" name="kegiatan" value="<?php echo htmlspecialchars($kegiatan['kegiatan']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Kegiatan</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo $kegiatan['tanggal']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="6" required><?php echo htmlspecialchars($kegiatan['deskripsi']); ?></textarea>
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