<?php
session_start();
include 'koneksi.php';

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $sandi = $_POST['sandi'];

    $query = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE email = '$email'");
    $data = mysqli_fetch_assoc($query);

    if($data && password_verify($sandi, $data['sandi'])) {
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        echo "<script>alert('Selamat datang, ".$data['nama']."!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Email atau kata sandi salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alam Nusantara</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-box animated">
            <div class="icon-top"><i class="fas fa-leaf"></i></div>
            <h2>Selamat Datang</h2>
            <p class="sub-text">Masuk untuk menjelajahi keindahan alam</p>
            
            <form method="POST" class="form-style">
                <div class="input-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="Email Anda" required>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-lock"></i> Kata Sandi</label>
                    <input type="password" name="sandi" placeholder="Kata Sandi" required>
                </div>
                <button type="submit" class="btn-login-submit"><i class="fas fa-sign-in-alt"></i> Masuk</button>
            </form>

            <div class="register-link">
                <p>Belum punya akun? <a href="daftar.php" class="link-hijau">Daftar Gratis</a></p>
            </div>
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>