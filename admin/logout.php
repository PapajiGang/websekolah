<!-- File: admin/logout.php -->
<?php
session_start();

// Hapus cookie "Ingat Saya" dengan mengatur waktu kadaluarsanya di masa lalu
if (isset($_COOKIE['remember_me_admin'])) {
    setcookie('remember_me_admin', '', time() - 3600, '/');
}

// Hapus session
session_unset();
session_destroy();

// Arahkan ke halaman login
header("Location: login.php");
exit();
?>