<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

$active_menu = 'artikel';

include "../../koneksi.php";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola Artikel</h1>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Artikel Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM artikel ORDER BY id DESC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                while ($artikel = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($artikel['judul']); ?></td>
                        <td><?php echo htmlspecialchars($artikel['penulis']); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($artikel['tanggal'])); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $artikel['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?php echo $artikel['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus artikel ini?')">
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