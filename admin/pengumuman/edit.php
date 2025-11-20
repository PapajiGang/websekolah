<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
$active_menu = 'pengumuman';
include "../../koneksi.php";

 $id = $_GET['id'];
 $query = "SELECT * FROM pengumuman WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $pengumuman = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = !empty($_POST['tanggal_selesai']) ? "'".$_POST['tanggal_selesai']."'" : "NULL";
    $prioritas = $_POST['prioritas'];
    $gambar_lama = $pengumuman['gambar'];
    $gambar = $gambar_lama;

    if ($_FILES['gambar']['error'] == 0) {
        $nama_file = $_FILES['gambar']['name'];
        $tipe_file = $_FILES['gambar']['type'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($tipe_file, $allowed_types)) {
            $nama_file_unik = time() . "-" . basename($nama_file);
            $target_dir = "../../assets/images/" . $nama_file_unik;
            
            if ($gambar_lama && file_exists("../../assets/images/" . $gambar_lama)) {
                unlink("../../assets/images/" . $gambar_lama);
            }

            if (move_uploaded_file($tmp_file, $target_dir)) {
                $gambar = $nama_file_unik;
            }
        }
    }

    $query = "UPDATE pengumuman SET judul='$judul', isi='$isi', tanggal_mulai='$tanggal_mulai', tanggal_selesai=$tanggal_selesai, prioritas='$prioritas', gambar='$gambar' WHERE id=$id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
 $page_title = "Edit Pengumuman";
 $active_menu = 'pengumuman';
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Pengumuman</h1>
    </div>

    <form action="edit.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Pengumuman</label>
            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($pengumuman['judul']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label">Isi Pengumuman</label>
            <textarea class="form-control" id="isi" name="isi" rows="10" required><?php echo htmlspecialchars($pengumuman['isi']); ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tanggal_mulai" class="form-label">Tanggal Mulai Tayang</label>
                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo $pengumuman['tanggal_mulai']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="tanggal_selesai" class="form-label">Tanggal Selesai (Opsional)</label>
                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?php echo $pengumuman['tanggal_selesai']; ?>">
            </div>
        </div>
        <div class="mb-3">
            <label for="prioritas" class="form-label">Prioritas</label>
            <select class="form-select" id="prioritas" name="prioritas">
                <option value="normal" <?php echo ($pengumuman['prioritas'] == 'normal') ? 'selected' : ''; ?>>Normal</option>
                <option value="tinggi" <?php echo ($pengumuman['prioritas'] == 'tinggi') ? 'selected' : ''; ?>>Tinggi</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Ganti Gambar (Opsional)</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
            <input type="hidden" name="gambar_lama" value="<?php echo $pengumuman['gambar']; ?>">
        </div>
        <div class="mb-3">
            <img src="../../assets/images/<?php echo htmlspecialchars($pengumuman['gambar']); ?>" width="150" class="img-thumbnail" alt="Gambar Saat Ini">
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