<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../koneksi.php";

 $id = $_GET['id'];

 $query = "SELECT * FROM berita WHERE id = $id";
 $result = mysqli_query($koneksi, $query);
 $berita = mysqli_fetch_assoc($result);
 $folder = '../../assets/images/';
if ($berita['gambar'] && file_exists($folder . $berita['gambar'])) {
    unlink($folder . $berita['gambar']);
}

mysqli_query($koneksi, "DELETE FROM berita WHERE id = $id");

header("Location: index.php");
exit();
?>