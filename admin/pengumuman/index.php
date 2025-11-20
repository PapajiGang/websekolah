<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
 $active_menu = 'pengumuman';
include "../../koneksi.php";
include "../includes/header.php";
include "../includes/sidebar.php";

 $page_title = "Kelola Pengumuman";
 $active_menu = 'pengumuman';
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola Pengumuman</h1>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pengumuman Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Periode Aktif</th>
                    <th>Prioritas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT *, IF(tanggal_selesai IS NULL, 'Selamanya', CONCAT(DATE_FORMAT(tanggal_mulai, '%d %b %Y'), ' - ', DATE_FORMAT(tanggal_selesai, '%d %b %Y'))) AS periode FROM pengumuman ORDER BY prioritas DESC, created_at DESC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                while ($pengumuman = mysqli_fetch_assoc($result)) {
                    $is_expired = ($pengumuman['tanggal_selesai'] && date('Y-m-d') > $pengumuman['tanggal_selesai']);
                    $priority_badge = ($pengumuman['prioritas'] == 'tinggi') ? 'bg-danger' : 'bg-secondary';
                    $priority_text = ($pengumuman['prioritas'] == 'tinggi') ? 'Tinggi' : 'Normal';
                ?>
                    <tr class="<?php echo $is_expired ? 'table-secondary' : ''; ?>">
                        <td><?php echo $no++; ?></td>
                        <td>
                            <?php if (!empty($pengumuman['gambar'])): ?>
                                <img src="../../assets/images/<?php echo htmlspecialchars($pengumuman['gambar']); ?>" width="80" class="img-thumbnail" alt="Gambar">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($pengumuman['judul']); ?></td>
                        <td><?php echo htmlspecialchars($pengumuman['periode']); ?></td>
                        <td><span class="badge <?php echo $priority_badge; ?>"><?php echo $priority_text; ?></span></td>
                        <td>
                            <a href="edit.php?id=<?php echo $pengumuman['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?php echo $pengumuman['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pengumuman ini?')">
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