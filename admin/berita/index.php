<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../koneksi.php";

 $page_title = "Kelola Berita";
 $active_menu = 'berita';

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">
<!-- Main Content -->
</div>

<?php include "../includes/footer.php"; ?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola Berita</h1>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Berita Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM berita ORDER BY id DESC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                while ($berita = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><img src="../../assets/images/<?php echo htmlspecialchars($berita['gambar']); ?>" width="80" class="rounded shadow-sm"></td>
                        <td><?php echo htmlspecialchars($berita['judul']); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($berita['tanggal'])); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $berita['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?php echo $berita['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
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