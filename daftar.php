<?php
include 'koneksi.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $sandi = $_POST['sandi'];
    $sandi_hash = password_hash($sandi, PASSWORD_DEFAULT); // Enkripsi sandi

    $cek_email = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE email = '$email'");
    if(mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        $simpan = mysqli_query($koneksi, "INSERT INTO pengguna (nama, email, sandi) VALUES ('$nama', '$email', '$sandi_hash')");
        if($simpan) {
            echo "<script>alert('Pendaftaran berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Gagal mendaftar!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Alam Nusantara</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-box animated">
            <div class="icon-top"><i class="fas fa-user-plus"></i></div>
            <h2>Buat Akun Baru</h2>
            <p class="sub-text">Bergabunglah bersama pecinta alam</p>
            
            <form method="POST" class="form-style">
                <div class="input-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Nama Anda" required>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="Email Aktif" required>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-lock"></i> Kata Sandi</label>
                    <input type="password" name="sandi" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn-login-submit"><i class="fas fa-check"></i> Daftar Sekarang</button>
            </form>

            <div class="register-link">
                <p>Sudah punya akun? <a href="login.php" class="link-hijau">Masuk di sini</a></p>
            </div>
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>