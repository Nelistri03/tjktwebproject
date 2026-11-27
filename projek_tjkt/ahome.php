<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil data beranda yang ada di database
$q_home = mysqli_query($conn, "SELECT * FROM tb_home LIMIT 1");
$home = mysqli_fetch_assoc($q_home);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Beranda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/ahome.css">
</head>
<body>

    <div class="admin-container">
        
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-profile">
                <img src="assets/img/logo tkj.png" alt="Profile Admin" class="avatar">
                <p>Selamat datang Admin!</p>
            </div>

            <nav class="sidebar-nav">
                <ul>
                    <li><a href="ahome.php" class="active">Beranda</a></li>
                    <li><a href="aprofile.php">Profil</a></li>
                    <li><a href="anews.php">Artikel</a></li>
                    <li><a href="agallery.php">Galeri</a></li>
                    <li><a href="acontact.php">Kontak</a></li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <a href="logout.php" class="btn-keluar">Keluar</a>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-content">
            <div class="card-form">
                <h2 class="page-title">Beranda</h2>

                <form action="proses_home.php" method="POST" enctype="multipart/form-data">
                    
                    <!-- Row 1: Nama Jurusan & Nama Instansi -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Jurusan</label>
                            <input type="text" name="nama_jurusan" value="<?= htmlspecialchars($home['nama_jurusan'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Nama Instansi</label>
                            <input type="text" name="nama_instansi" value="<?= htmlspecialchars($home['nama_instansi'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Row 2: Banner Website (Bentuk Lingkaran Bulat) -->
                    <div class="banner-wrapper">
                        <label class="section-label">Banner Website (Hero Image)</label>
                        <!-- Row 2: Banner Website (Bentuk Lingkaran Bulat) -->
                    <div style="margin: 20px 0; background: #ffffff; border: 2px dashed #3b82f6; border-radius: 16px; padding: 25px; text-align: center;">
                        <label style="display: block; font-weight: 700; color: #0f172a; margin-bottom: 15px; font-size: 14px;">Banner Website (Hero Image)</label>
                        
                        <!-- Preview Foto Lingkaran Hero -->
                        <div id="banner-preview-box" style="margin: 0 auto 15px auto; width: 220px; height: 220px; border-radius: 50%; overflow: hidden; border: 4px solid #ffffff; box-shadow: 0 8px 20px rgba(0,0,0,0.15); background-color: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                            <img id="banner-img-preview" src="<?= !empty($home['banner']) ? 'uploads/' . $home['banner'] : 'assets/img/sekolah.jpeg'; ?>" alt="Preview Banner" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        <!-- Tombol Unggah & Status File -->
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                            <label for="banner-file" style="cursor: pointer; background-color: #0038ff; color: #ffffff; padding: 10px 24px; border-radius: 25px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 12px rgba(0, 56, 255, 0.3); display: inline-flex; align-items: center; gap: 8px; transition: 0.2s;">
                                <i class="fa-solid fa-arrow-up-from-bracket"></i> Unggah Banner Baru
                            </label>
                            <input type="file" id="banner-file" name="banner" accept="image/*" style="display: none;" onchange="previewBanner(this)">
                            
                            <p id="banner-file-status" style="font-size: 13px; color: #475569; margin-top: 5px; font-weight: 600;">
                                <?= !empty($home['banner']) ? htmlspecialchars($home['banner']) : 'Klik tombol di atas untuk memilih gambar'; ?>
                            </p>
                            <span style="font-size: 11px; color: #94a3b8;">Format yang diperbolehkan: PNG, JPG, JPEG</span>
                        </div>
                    </div>
                    </div>

                    <!-- Row 3: Logo Jurusan & Logo Instansi -->
                    <div class="file-group" style="margin-top: 20px;">
                        <label class="file-label">Logo Jurusan</label>
                        <label for="logo-jurusan" class="btn-pilih-file" style="cursor: pointer;">Pilih File</label>
                        <input type="file" id="logo-jurusan" name="logo_jurusan" accept="image/*" hidden onchange="previewLogo(this, 'status-logo-jurusan', 'preview-logo-jurusan')">
                        <span id="status-logo-jurusan" class="file-status"><?= !empty($home['logo_jurusan']) ? htmlspecialchars($home['logo_jurusan']) : 'Tidak ada file terpilih'; ?></span>
                        <img id="preview-logo-jurusan" class="logo-preview-small" src="<?= !empty($home['logo_jurusan']) ? 'uploads/' . $home['logo_jurusan'] : ''; ?>" style="<?= !empty($home['logo_jurusan']) ? 'display:inline-block;' : 'display:none;'; ?>" alt="Preview Logo">
                    </div>

                    <div class="file-group">
                        <label class="file-label">Logo Instansi</label>
                        <label for="logo-instansi" class="btn-pilih-file" style="cursor: pointer;">Pilih File</label>
                        <input type="file" id="logo-instansi" name="logo_instansi" accept="image/*" hidden onchange="previewLogo(this, 'status-logo-instansi', 'preview-logo-instansi')">
                        <span id="status-logo-instansi" class="file-status"><?= !empty($home['logo_instansi']) ? htmlspecialchars($home['logo_instansi']) : 'Tidak ada file terpilih'; ?></span>
                        <img id="preview-logo-instansi" class="logo-preview-small" src="<?= !empty($home['logo_instansi']) ? 'uploads/' . $home['logo_instansi'] : ''; ?>" style="<?= !empty($home['logo_instansi']) ? 'display:inline-block;' : 'display:none;'; ?>" alt="Preview Logo">
                    </div>

                    <!-- Row 4: Keunggulan 1, 2, 3 -->
                    <div class="form-group" style="margin-top: 20px;">
                        <label>Keunggulan 1</label>
                        <input type="text" name="keunggulan_1" value="<?= htmlspecialchars($home['keunggulan_1'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Keunggulan 2</label>
                        <input type="text" name="keunggulan_2" value="<?= htmlspecialchars($home['keunggulan_2'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Keunggulan 3</label>
                        <input type="text" name="keunggulan_3" value="<?= htmlspecialchars($home['keunggulan_3'] ?? ''); ?>">
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="form-action" style="margin-top: 30px;">
                        <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
                    </div>

                </form>
            </div>
        </main>

    </div>

    <script>
        function previewBanner(input) {
            const previewBox = document.getElementById('banner-preview-box');
            const previewImg = document.getElementById('banner-img-preview');
            const statusText = document.getElementById('banner-file-status');
            
            if (input.files && input.files[0]) {
                statusText.textContent = input.files[0].name;
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewBox.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewLogo(input, statusId, previewImgId) {
            const statusSpan = document.getElementById(statusId);
            const previewImg = document.getElementById(previewImgId);
            
            if (input.files && input.files[0]) {
                statusSpan.textContent = input.files[0].name;
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'inline-block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>