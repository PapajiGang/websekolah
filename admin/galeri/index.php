<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

$active_menu = 'galeri';
include "../../koneksi.php";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola Galeri Foto</h1>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Foto
        </a>
    </div>

    <div class="row">
        <?php
        $query = "SELECT * FROM galeri ORDER BY id DESC";
        $result = mysqli_query($koneksi, $query);
        while ($foto = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card">
                    <img src="../../assets/images/<?php echo htmlspecialchars($foto['foto']); ?>" class="card-img-top" style="height: 180px; object-fit: cover;" alt="...">
                    <div class="card-body p-2">
                        <h6 class="card-title"><?php echo htmlspecialchars($foto['judul']); ?></h6>
                        <a href="hapus.php?id=<?php echo $foto['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus foto ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const body = document.body;

    toggleBtn.addEventListener('click', function() {
        body.classList.toggle('sidebar-collapsed');
    });
</script>

<?php include "../includes/footer.php"; ?>