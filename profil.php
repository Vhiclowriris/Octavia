<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Alam Nusantara</title>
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
            <li><a href="profil.php" class="active-nav">Profil</a></li>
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

    <!-- Header Profil -->
    <header class="profil-header">
        <div class="overlay"></div>
        <div class="profil-header-content animated-fade">
            <div class="profil-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <h1>Clarita Tika Maharani dan Octaviolola Riris</h1>
            <p class="profil-nim">NIM: 243026019 / 243026029</p>
            <p class="profil-tagline">Mahasiswa Sistem Informasi &bull; Web Developer &bull; Pecinta Alam Indonesia</p>
            <div class="profil-sosmed">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
            </div>
        </div>
    </header>

    <!-- Tentang Saya -->
    <section class="profil-tentang">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-address-card"></i> Tentang Kami</h2>
            <div class="tentang-grid">
                <div class="tentang-text">
                    <p>Halo! Kami adalah mahasiswa aktif program studi Sistem Informasi. Kami memiliki ketertarikan di bidang pengembangan web, desain UI/UX, dan kewirausahaan digital.</p>
                    <p>Melalui berbagai proyek perkuliahan, Kami terus mengasah kemampuan dalam membangun aplikasi berbasis web yang fungsional dan informatif, salah satunya adalah website <strong>Alam Nusantara</strong> ini.</p>
                    <div class="skill-tags">
                        <span class="tag">PHP</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">HTML & CSS</span>
                        <span class="tag">JavaScript</span>
                        <span class="tag">UI/UX Design</span>
                    </div>
                </div>
                <div class="tentang-info">
                    <div class="info-item"><i class="fas fa-university"></i> <span>Universitas Pignatelli Triputra — Sistem Informasi</span></div>
                    <div class="info-item"><i class="fas fa-id-card"></i> <span>NIM 243026019 <br>
                    243026029</span></div>
                    <div class="info-item"><i class="fas fa-envelope"></i> <span>claritasky7@gmail.com<br> octaviariris286@gmail.com</span></div>
                    <div class="info-item"><i class="fas fa-map-marker-alt"></i> <span>Indonesia</span></div>
                    <div class="info-item"><i class="fas fa-calendar-alt"></i> <span>Angkatan 2024</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Slideshow Project -->
    <section class="project-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-laptop-code"></i> Project yang Telah Dibuat</h2>

            <!-- Slideshow -->
            <div class="slideshow-container">
                <!-- Slide 1 -->
                <div class="slide active">
                    <img src="asset/figmariris.png" alt="UI/UX DESAIN UMKM">
                    <div class="slide-caption">
                        <span class="slide-badge">Project 1</span>
                        <h3>TumparCraft</h3>
                        <p>Project ini adalah desain UI/UX aplikasi mobile "TumparCraft" di Figma, sebuah e-commerce yang menjual produk kerajinan tradisional Indonesia. Desainnya mencakup halaman login, katalog, dan detail produk dengan tampilan bertema warna pink dan aksen motif tenun khas daerah.</p>
                        <div class="slide-tech"><span>Figma</span></div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="slide">
                    <img src="asset/pboriris.png" alt="Aplikasi CRUD Manajemen Barang">
                    <div class="slide-caption">
                        <span class="slide-badge">Project 2</span>
                        <h3>Aplikasi Manajemen Barang</h3>
                        <p>Aplikasi Desktop berbasis GUI (Graphical User Interface) menggunakan Java Swing untuk manajemen data barang/inventaris dengan operasi CRUD (Create, Read, Update, Delete).</p>
                        <div class="slide-tech"><span>vsc</span><span>CRUD</span><span>MySQL</span><span>JWT Auth</span></div>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="slide">
                    <img src="asset/Iot.jpeg" alt= "PROJECT: PENGUKUR JARAK DIGITAL (ULTRASONIC DISTANCE METER)">
                    <div class="slide-caption">
                        <span class="slide-badge">Project 3</span>
                        <h3>PENGUKUR JARAK DIGITAL</h3>
                        <p>KAngka 1194 cm (sekitar 12 meter) cukup jauh untuk sensor HC-SR04 (biasanya max 400cm). Kemungkinan besar ini adalah error reading (benda terlalu jauh sehingga sensor timeout) atau memang ada benda yang sangat jauh.
</p>
                        <div class="slide-tech"><span>Arduino IDE</span><span>library Adafruit_SSD1306</span><span>C++</span></div>
                    </div>
                </div>

                <!-- Kontrol Slideshow -->
                <button class="slide-prev" onclick="ubahSlide(-1)"><i class="fas fa-chevron-left"></i></button>
                <button class="slide-next" onclick="ubahSlide(1)"><i class="fas fa-chevron-right"></i></button>

                <!-- Indikator -->
                <div class="slide-dots">
                    <span class="dot aktif" onclick="keSlide(0)"></span>
                    <span class="dot" onclick="keSlide(1)"></span>
                    <span class="dot" onclick="keSlide(2)"></span>
                </div>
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
                    <li><a href="profil.php">Profil</a></li>
                    <li><a href="destinasi.php">Data Destinasi</a></li>
                </ul>
            </div>
            <div class="footer-kontak">
                <h4>Kontak Kami</h4>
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

    <script>
        let indexSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');

        function tampilSlide(n) {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('aktif'));
            indexSlide = (n + slides.length) % slides.length;
            slides[indexSlide].classList.add('active');
            dots[indexSlide].classList.add('aktif');
        }

        function ubahSlide(arah) { tampilSlide(indexSlide + arah); }
        function keSlide(n) { tampilSlide(n); }

        // Auto slide setiap 4 detik
        setInterval(() => ubahSlide(1), 4000);
    </script>
</body>
</html>
