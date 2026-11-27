<?php
// 1. Wajib taruh penampil error di BARIS PALING ATAS
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php';

if (isset($_SESSION['admin'])) {
    header("Location: ahome.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // CATATAN: Jika nama tabel di database kamu bernama 'admin', ganti 'login' di bawah jadi 'admin'
    $query  = "SELECT * FROM login WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    // Cek apakah query berhasil dieksekusi
    if ($result && mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['admin'] = $data['username'];
        header("Location: ahome.php");
        exit;
    } else {
        $error = 'Username atau password salah (atau tabel database tidak ditemukan)!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - TJKT SMKN 1 Kawali</title>
    <link rel="stylesheet" href="assets/css/stlogin.css">
</head>
<body>

    <div class="bg-shape"></div>

    <!-- NAVBAR LOGIN -->
    <nav class="navbar-login">
        <div class="nav-left">
            <a href="index.php" class="btn-kembali">Kembali</a>
        </div>
        
        <div class="nav-right">
            <img src="assets/img/logo smkn.png" alt="Logo SMKN 1 KAWALI">
            <img src="assets/img/logo tkj.png" alt="Logo TJKT">
            <div class="nav-text">
                <strong>Teknik Komputer dan Jaringan</strong><br>
                <span>SMK Negeri 1 Kawali</span>
            </div>
        </div>
    </nav>

    <!-- AREA KONTEN UTAMA -->
    <div class="login-container">
        <div class="login-left">
            <h1><span>SELAMAT DATANG</span><br><span>KEMBALI!!</span></h1>
            <p>Masuk untuk mengelola konten, memperbarui informasi, dan pemeliharaan website TJKT SMKN 1 Kawali</p>
        </div>

        <div class="login-right">
            <div class="login-card">
                <h2>MASUK</h2>
                
                <?php if ($error != ''): ?>
                    <div class="alert"><?= $error; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" required>
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                    </div>

                    <button type="submit" name="login" class="btn-masuk">Masuk</button>
                </form>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer-login">
        © 2026 TJKT SMKN 1 Kawali. Seluruh hak dilindungi undang-undang.
    </footer>

</body>
</html>