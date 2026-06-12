<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alam Nusantara | Keindahan Indonesia</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigasi -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-mountain-sun"></i> Alam Nusantara
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="profil.php">Profil</a></li>
            <li><a href="#wisata">Wisata</a></li>
            <li><a href="#galeri">Galeri</a></li>
            <li><a href="#artikel">Artikel</a></li>
            <li><a href="destinasi.php">Data Destinasi</a></li>
            <li id="tombolAksi">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="btn-login"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login"><i class="fas fa-user-lock"></i> Masuk / Daftar</a>
                <?php endif; ?>
            </li>
        </ul>
    </nav>

    <!-- Bagian Utama / Hero -->
    <section id="beranda" class="hero">
        <div class="overlay"></div>
        <div class="hero-content animated-fade">
            <h1>Jelajahi Keindahan <span class="text-hijau">Indonesia</span></h1>
            <p>Negara kepulauan dengan jutaan pesona alam yang memukau, dari gunung tertinggi hingga laut terdalam.</p>
            <div class="hero-buttons">
                <a href="#wisata" class="btn-primary">Jelajahi Sekarang</a>
                <a href="#tentang" class="btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
        </div>
        <div class="wave"></div>
    </section>

    <!-- Bagian Tentang Alam -->
    <section id="tentang" class="about-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-leaf"></i> Tentang Keindahan Alam Kita</h2>
            <div class="about-grid">
                <div class="about-text">
                    <h3>Indonesia, Surga di Bumi</h3>
                    <p>Indonesia memiliki keanekaragaman hayati tertinggi di dunia. Iklim tropis mendukung ribuan jenis flora dan fauna unik.</p>
                    <p>Dari Sabang sampai Merauke, gunung berapi, hutan tropis, dan garis pantai panjang menyimpan kekayaan alam luar biasa.</p>
                    <div class="features-list">
                        <div class="feature-item"><i class="fas fa-check-circle"></i> 17.000+ Pulau Indah</div>
                        <div class="feature-item"><i class="fas fa-check-circle"></i> 500+ Taman Nasional</div>
                        <div class="feature-item"><i class="fas fa-check-circle"></i> Situs Warisan Dunia UNESCO</div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="asset/andong.jpg" alt="Pemandangan Alam Indonesia">
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian Wisata Populer -->
    <section id="wisata" class="wisata-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-map-marker-alt"></i> Destinasi Wisata Populer</h2>
            <div class="card-container">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Gunung Bromo">
                    <div class="card-content">
                        <h3>Gunung Bromo</h3>
                        <p>Keindahan matahari terbit di balik lautan pasir luas, gunung berapi ikon Jawa Timur.</p>
                        <a href="#" class="card-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1505118380757-91f5f50592c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Hutan Kalimantan">
                    <div class="card-content">
                        <h3>Hutan Tropis Kalimantan</h3>
                        <p>Rumah orangutan & spesies langka, salah satu ekosistem terpenting dunia.</p>
                        <a href="#" class="card-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1518509445818-0b9b39b13a8a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Pantai Raja Ampat">
                    <div class="card-content">
                        <h3>Raja Ampat, Papua</h3>
                        <p>Surga bawah laut dengan keanekaragaman hayati tertinggi, terbaik untuk menyelam.</p>
                        <a href="#" class="card-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian Galeri -->
    <section id="galeri" class="galeri-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-images"></i> Galeri Keindahan</h2>
            <div class="galeri-grid">
                <div class="galeri-item"><img src="https://images.unsplash.com/photo-1493246507139-91e8fad9978e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Alam 1"></div>
                <div class="galeri-item"><img src="https://images.unsplash.com/photo-1472214103451-9374bd1c798e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Alam 2"></div>
                <div class="galeri-item"><img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Alam 3"></div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h3><i class="fas fa-leaf"></i> Alam Nusantara</h3>
                <p>Website edukasi pariwisata mengajak masyarakat mencintai, menjaga, dan melestarikan alam Indonesia.</p>
            </div>
            <div class="footer-links">
                <h4>Tautan</h4>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
            <li><a href="profil.php">Profil</a></li>
                    <li><a href="#wisata">Wisata</a></li>
                    <li><a href="#galeri">Galeri</a></li>
                </ul>
            </div>
            <div class="footer-kontak">
                <h4>Kontak Kami</h4>
                <!-- EMAIL SUDAH DIGANTI SESUAI PERMINTAANMU -->
                <p><i class="fas fa-envelope"></i> claritasky7@gmail.com</p>
                <p><i class="fas fa-envelope"></i> octaviariris286@gmail.com</p>
                <div class="sosmed">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2026 Alam Nusantara. Semua Hak Dilindungi.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>