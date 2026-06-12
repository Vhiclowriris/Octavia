<?php
session_start();
include 'koneksi.php';

// Buat tabel jika belum ada
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS destinasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    gambar_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pesan = "";

// CREATE - Tambah data
if(isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar_url = mysqli_real_escape_string($koneksi, $_POST['gambar_url']);
    $sql = "INSERT INTO destinasi (nama, lokasi, kategori, deskripsi, gambar_url) VALUES ('$nama','$lokasi','$kategori','$deskripsi','$gambar_url')";
    if(mysqli_query($koneksi, $sql)) $pesan = "sukses|Data destinasi berhasil ditambahkan!";
    else $pesan = "gagal|Gagal menambahkan data!";
}

// UPDATE - Edit data
if(isset($_POST['aksi']) && $_POST['aksi'] == 'edit') {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar_url = mysqli_real_escape_string($koneksi, $_POST['gambar_url']);
    $sql = "UPDATE destinasi SET nama='$nama', lokasi='$lokasi', kategori='$kategori', deskripsi='$deskripsi', gambar_url='$gambar_url' WHERE id=$id";
    if(mysqli_query($koneksi, $sql)) $pesan = "sukses|Data berhasil diperbarui!";
    else $pesan = "gagal|Gagal memperbarui data!";
}

// DELETE - Hapus data
if(isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if(mysqli_query($koneksi, "DELETE FROM destinasi WHERE id=$id"))
        $pesan = "sukses|Data berhasil dihapus!";
    else $pesan = "gagal|Gagal menghapus data!";
}

// READ - Ambil semua data
$hasil = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY created_at DESC");

// Ambil data untuk edit
$dataEdit = null;
if(isset($_GET['edit'])) {
    $idEdit = (int)$_GET['edit'];
    $qEdit = mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id=$idEdit");
    $dataEdit = mysqli_fetch_assoc($qEdit);
}

$pesanArr = $pesan ? explode('|', $pesan) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Destinasi - Alam Nusantara</title>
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
            <li><a href="profil.php">Profil</a></li>
            <li><a href="destinasi.php" class="active-nav">Data Destinasi</a></li>
            <li id="tombolAksi">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="btn-login"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login"><i class="fas fa-user-lock"></i> Masuk / Daftar</a>
                <?php endif; ?>
            </li>
        </ul>
    </nav>

    <!-- Header CRUD -->
    <div class="crud-header">
        <div class="overlay"></div>
        <div class="crud-header-content animated-fade">
            <i class="fas fa-database crud-header-icon"></i>
            <h1>Manajemen Data Destinasi</h1>
            <p>Tambah, lihat, edit, dan hapus data destinasi wisata Indonesia</p>
        </div>
    </div>

    <div class="container crud-container">

        <!-- Notifikasi -->
        <?php if($pesanArr): ?>
        <div class="alert alert-<?= $pesanArr[0] ?>">
            <i class="fas <?= $pesanArr[0]=='sukses' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
            <?= $pesanArr[1] ?>
        </div>
        <?php endif; ?>

        <!-- Form Tambah / Edit -->
        <div class="crud-form-card">
            <h3><i class="fas <?= $dataEdit ? 'fa-edit' : 'fa-plus-circle' ?>"></i>
                <?= $dataEdit ? 'Edit Data Destinasi' : 'Tambah Destinasi Baru' ?>
            </h3>
            <form method="POST" class="crud-form">
                <input type="hidden" name="aksi" value="<?= $dataEdit ? 'edit' : 'tambah' ?>">
                <?php if($dataEdit): ?>
                    <input type="hidden" name="id" value="<?= $dataEdit['id'] ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-map-marked-alt"></i> Nama Destinasi</label>
                        <input type="text" name="nama" placeholder="Cth: Gunung Bromo" required
                            value="<?= $dataEdit ? htmlspecialchars($dataEdit['nama']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Lokasi / Provinsi</label>
                        <input type="text" name="lokasi" placeholder="Cth: Jawa Timur" required
                            value="<?= $dataEdit ? htmlspecialchars($dataEdit['lokasi']) : '' ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Kategori</label>
                        <select name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $kategoriList = ['Gunung','Pantai','Hutan','Danau','Air Terjun','Budaya','Bawah Laut','Taman Nasional'];
                            foreach($kategoriList as $k):
                                $sel = ($dataEdit && $dataEdit['kategori']==$k) ? 'selected' : '';
                            ?>
                            <option value="<?= $k ?>" <?= $sel ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-image"></i> URL Gambar (opsional)</label>
                        <input type="text" name="gambar_url" placeholder="https://..."
                            value="<?= $dataEdit ? htmlspecialchars($dataEdit['gambar_url']) : '' ?>">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label><i class="fas fa-align-left"></i> Deskripsi</label>
                    <textarea name="deskripsi" placeholder="Jelaskan keindahan destinasi ini..." rows="3"><?= $dataEdit ? htmlspecialchars($dataEdit['deskripsi']) : '' ?></textarea>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn-crud-submit">
                        <i class="fas <?= $dataEdit ? 'fa-save' : 'fa-plus' ?>"></i>
                        <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Destinasi' ?>
                    </button>
                    <?php if($dataEdit): ?>
                    <a href="destinasi.php" class="btn-crud-batal"><i class="fas fa-times"></i> Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tabel Data -->
        <div class="crud-table-card">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> Daftar Destinasi Wisata</h3>
                <span class="badge-count"><?= mysqli_num_rows($hasil) ?> Destinasi</span>
            </div>

            <?php if(mysqli_num_rows($hasil) > 0): ?>
            <div class="table-responsive">
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Destinasi</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($hasil)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if($row['gambar_url']): ?>
                                <img src="<?= htmlspecialchars($row['gambar_url']) ?>" alt="" class="tbl-img">
                                <?php endif; ?>
                                <strong><?= htmlspecialchars($row['nama']) ?></strong>
                            </td>
                            <td><i class="fas fa-map-marker-alt" style="color:var(--cokelat)"></i> <?= htmlspecialchars($row['lokasi']) ?></td>
                            <td><span class="badge-kategori"><?= htmlspecialchars($row['kategori']) ?></span></td>
                            <td class="td-desk"><?= htmlspecialchars(substr($row['deskripsi'],0,60)) ?>...</td>
                            <td>
                                <a href="destinasi.php?edit=<?= $row['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="destinasi.php?hapus=<?= $row['id'] ?>" class="btn-hapus"
                                    onclick="return confirm('Yakin hapus destinasi ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-map-marked-alt"></i>
                <p>Belum ada data destinasi. Tambahkan yang pertama!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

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

</body>
</html>
