<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil semua data galeri dari database
$q_gallery = mysqli_query($conn, "SELECT * FROM tb_gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Galeri</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/anews.css">
    <style>
        /* Styling khusus untuk grid preview multi-foto di modal */
        .gallery-preview-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            max-height: 130px;
            overflow-y: auto;
            margin-bottom: 12px;
            padding: 5px;
            background: #f1f5f9;
            border-radius: 8px;
        }
        .gallery-preview-grid img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
        }
    </style>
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
                    <li><a href="ahome.php">Beranda</a></li>
                    <li><a href="aprofile.php">Profil</a></li>
                    <li><a href="anews.php">Artikel</a></li>
                    <li><a href="agallery.php" class="active">Galeri</a></li>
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
                <h2 class="page-title">Galeri Dokumentasi</h2>

                <!-- Tombol Tambah Data -->
                <div class="tambah-wrapper">
                    <button type="button" class="btn-tambah" onclick="openModalGallery()">Tambah Foto</button>
                </div>

                <!-- TABEL DATA GALERI -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 10%;" class="text-center">No</th>
                                <th style="width: 40%;" class="text-center">Foto Dokumentasi</th>
                                <th style="width: 25%;" class="text-center">Tanggal</th>
                                <th style="width: 25%;" class="text-center">Aksi/Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if(mysqli_num_rows($q_gallery) > 0):
                                while($gal = mysqli_fetch_assoc($q_gallery)): 
                                    $img_path = (!empty($gal['foto']) && file_exists('uploads/' . $gal['foto'])) ? 'uploads/' . $gal['foto'] : 'assets/img/sekolah.jpeg';
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center">
                                    <img src="<?= $img_path; ?>" alt="Foto Galeri" style="width: 80px; height: 50px; border-radius: 8px; object-fit: cover;">
                                </td>
                                <td class="text-center"><?= $gal['tanggal'] ?? '-'; ?></td>
                                <td class="text-center action-btns">
                                    <a href="proses_gallery.php?aksi=hapus&id=<?= $gal['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus foto ini dari galeri?')">Hapus</a>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada foto galeri. Klik "Tambah Foto" untuk mengunggah.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>

    </div>

    <!-- MODAL FORM INPUT FOTO GALERI -->
    <div id="modal-gallery" class="modal-overlay">
        <div class="modal-card">
            <!-- Tombol Silang (X) di Pojok Kanan Atas -->
            <button type="button" class="btn-close-modal" onclick="closeModalGallery()">&times;</button>

            <h3 style="font-size: 16px; color: #05174d; margin-bottom: 15px; font-weight: 700;">Tambah Dokumentasi Foto</h3>

            <form action="proses_gallery.php" method="POST" enctype="multipart/form-data">
                <!-- Dropzone Upload Gambar -->
                <div class="banner-wrapper">
                    <div class="dropzone">
                        <!-- Container Thumbnail Preview Multi Gambar -->
                        <div id="gallery-preview-container" class="gallery-preview-grid" style="display: none;"></div>

                        <label for="gallery-file" class="btn-upload">
                            <i class="fa-solid fa-arrow-up-from-bracket"></i> Unggah Beberapa Foto
                        </label>
                        <input type="file" id="gallery-file" name="foto[]" multiple hidden required onchange="previewGalleryImages(this)">
                        <p class="dropzone-text" id="gallery-file-status">Pilih atau seret file kesini</p>
                        <span class="dropzone-sub">Bisa pilih lebih dari 1 file (PNG, JPG, JPEG)</span>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="modal-action">
                    <button type="submit" name="simpan_gallery" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalGallery() {
            document.getElementById('gallery-preview-container').style.display = 'none';
            document.getElementById('gallery-preview-container').innerHTML = '';
            document.getElementById('gallery-file-status').textContent = 'Pilih atau seret file kesini';
            document.getElementById('gallery-file').value = '';
            document.getElementById('modal-gallery').style.display = 'flex';
        }

        function closeModalGallery() {
            document.getElementById('modal-gallery').style.display = 'none';
        }

        // Fungsi Preview Multi Gambar (Thumbnail Grid)
        function previewGalleryImages(input) {
            const previewContainer = document.getElementById('gallery-preview-container');
            const statusText = document.getElementById('gallery-file-status');
            
            previewContainer.innerHTML = ''; // Bersihkan preview sebelumnya

            if (input.files && input.files.length > 0) {
                statusText.textContent = input.files.length + ' file terpilih siap diunggah';
                previewContainer.style.display = 'flex';

                // Loop membaca setiap file yang dipilih untuk ditampilkan thumbnailnya
                for (let i = 0; i < input.files.length; i++) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        previewContainer.appendChild(img);
                    }
                    reader.readAsDataURL(input.files[i]);
                }
            } else {
                statusText.textContent = 'Pilih atau seret file kesini';
                previewContainer.style.display = 'none';
            }
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modal-gallery');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>