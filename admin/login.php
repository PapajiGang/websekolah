<!-- File: admin/login.php -->
<?php
session_start();
include "../koneksi.php";

// Jika sudah login, langsung alihkan ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Ambil username dari cookie jika ada, untuk mengisi form
 $remembered_username = '';
if (isset($_COOKIE['remember_me_admin'])) {
    $remembered_username = $_COOKIE['remember_me_admin'];
}

 $error = '';
if (isset($_POST['login'])) {
    // Lindungi input dari SQL Injection
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);
    $cek = mysqli_num_rows($result);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($result);
        
        // VERIFIKASI PASSWORD YANG AMAN MENGGUNAKAN HASH
        if (password_verify($password, $data['password'])) {
            // Login berhasil, buat session
            $_SESSION['admin'] = $data['username'];
            $_SESSION['id_admin'] = $data['id'];

            // CEK "INGAT SAYA"
            if (isset($_POST['remember_me'])) {
                // Buat cookie yang berisi username, berlaku selama 30 hari
                $cookie_name = 'remember_me_admin';
                $cookie_value = $data['username'];
                $cookie_time = time() + (86400 * 30); // 86400 detik = 1 hari
                setcookie($cookie_name, $cookie_value, $cookie_time, "/");
            }
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MI PSM Sidorejo</title>
    
    <!-- Tambahkan Bootstrap CSS dan Icons agar skrip baru berfungsi -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* CSS untuk tampilan card */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5; /* Latar belakang abu-abu muda */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .login-card h2 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #333;
        }

        .login-card p {
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; /* Penting agar padding tidak menambah lebar */
            font-size: 16px;
        }

        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }

        .form-check {
            text-align: left;
            margin-bottom: 20px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-login:hover {
            background-color: #0056b3;
        }
        
        /* Gaya untuk pesan error */
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

    </style>
</head>
<body>

    <div class="login-card">
        <img src="https://mipsmsidorejo.my.id/media_library/images/fabf0a1a2397c9882a107462e4fda11d.jpeg" alt="Logo MI PSM Sidorejo" width="150" style="margin-bottom: 20px;">
        <h2>Portal Administrasi</h2>
        <p>MI PSM Sidorejo</p>

        <?php if ($error) : ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" value="<?php echo htmlspecialchars($remembered_username); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="form-check">
                <input type="checkbox" id="remember_me" name="remember_me" required>
                <label for="remember_me">Ingat Saya</label>
            </div>

            <button type="submit" name="login" class="btn-login">Masuk</button>
            
        </form>

        <!-- Skrip baru ditambahkan di sini -->
        <div class="text-center mt-4">
            <a href="../index.php" class="text-decoration-none text-muted">
                <i class="bi bi-house-fill"></i> Kembali ke Website
            </a>
        </div>
    </div>

</body>
</html>