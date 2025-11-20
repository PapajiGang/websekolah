<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../koneksi.php";

 $id = $_GET['id'];

 $query = "SELECT * FROM pengumuman WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $pengumuman = mysqli_fetch_assoc($result);
 $folder = '../../assets/images/';
if ($pengumuman['gambar'] && file_exists($folder . $pengumuman['gambar'])) {
    unlink($folder . $pengumuman['gambar']);
}

mysqli_query($koneksi, "DELETE FROM pengumuman WHERE id = $id");

header("Location: index.php");
exit();
?>