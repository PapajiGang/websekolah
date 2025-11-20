<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "gt_websekolah";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
// echo "Koneksi berhasil!"; // Uncomment untuk mengecek, lalu comment lagi setelah berhasil
?>