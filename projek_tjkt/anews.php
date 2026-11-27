<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil semua data artikel dari database
$q_news = mysqli_query($conn, "SELECT * FROM tb_news ORDER BY id DESC");
?> 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Artikel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/anews.css">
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
                    <li><a href="anews.php" class="active">Artikel</a></li>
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
                <h2 class="page-title">Artikel</h2>

                <!-- Tombol Tambah Data -->
                <div class="tambah-wrapper">
                    <button type="button" class="btn-tambah" onclick="openModalNews()">Tambah Data</button>
                </div>

                <!-- TABEL DATA ARTIKEL -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul Berita</th>
                                <th>Isi Berita</th>
                                <th>Aksi/opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if(mysqli_num_rows($q_news) > 0):
                                while($news = mysqli_fetch_assoc($q_news)): 
                                    $img_path = (!empty($news['gambar']) && file_exists('uploads/' . $news['gambar'])) ? 'uploads/' . $news['gambar'] : 'assets/img/sekolah.jpeg';
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center">
                                    <img src="<?= $img_path; ?>" alt="Gambar Berita" class="table-img-preview">
                                </td>
                                <td><?= htmlspecialchars($news['judul']); ?></td>
                                <td class="desc-cell">
                                    <?= htmlspecialchars(mb_strimwidth($news['deskripsi'], 0, 60, "...")); ?>
                                </td>
                                <td class="text-center action-btns">
                                    <button type="button" class="btn-edit" onclick="editNews(<?= htmlspecialchars(json_encode($news), ENT_QUOTES, 'UTF-8'); ?>)">Edit</button>
                                    <a href="proses_news.php?aksi=hapus&id=<?= $news['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada artikel. Klik "Tambah Data" untuk membuat baru.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>

    </div>

    <!-- MODAL FORM INPUT ARTIKEL (PERSIS MOCKUP) -->
    <div id="modal-news" class="modal-overlay">
        <div class="modal-card">
            <!-- Tombol Silang (X) di Pojok Kanan Atas -->
            <button type="button" class="btn-close-modal" onclick="closeModalNews()">&times;</button>

            <form action="proses_news.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_news" id="modal-id">

                <div class="form-group">
                    <label>Judul Berita </label>
                    <input type="text" name="judul" id="modal-judul" maxlength="100" required placeholder="Maksimal 100 karakter...">
                </div>

                <!-- Dropzone Upload Gambar -->
                <div class="banner-wrapper">
                    <div class="dropzone">
                        <div id="news-preview-box" class="banner-preview-box" style="display:none;">
                            <img id="news-img-preview" src="" alt="Preview Gambar">
                        </div>

                        <label for="news-file" class="btn-upload">
                            <i class="fa-solid fa-arrow-up-from-bracket"></i> Unggah
                        </label>
                        <input type="file" id="news-file" name="gambar" hidden onchange="previewNewsImage(this)">
                        <p class="dropzone-text" id="news-file-status">Pilih atau seret file kesini</p>
                        <span class="dropzone-sub">File diperbolehkan PNG, JPG, JPEG</span>
                    </div>
                </div>

                <!-- Isi Berita -->
                <div class="form-group" style="margin-top: 15px;">
                    <label>Isi Berita</label>
                    <textarea name="deskripsi" id="modal-deskripsi" rows="4" required></textarea>
                </div>

                <!-- Tombol Simpan -->
                <div class="modal-action">
                    <button type="submit" name="simpan_news" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Logic
        function openModalNews() {
            document.getElementById('modal-id').value = '';
            document.getElementById('modal-judul').value = '';
            document.getElementById('modal-deskripsi').value = '';
            document.getElementById('news-preview-box').style.display = 'none';
            document.getElementById('news-file-status').textContent = 'Pilih atau seret file kesini';
            document.getElementById('modal-news').style.display = 'flex';
        }

        function editNews(data) {
            document.getElementById('modal-id').value = data.id;
            document.getElementById('modal-judul').value = data.judul;
            document.getElementById('modal-deskripsi').value = data.deskripsi;
            
            if (data.gambar) {
                document.getElementById('news-img-preview').src = 'uploads/' + data.gambar;
                document.getElementById('news-preview-box').style.display = 'block';
                document.getElementById('news-file-status').textContent = data.gambar;
            } else {
                document.getElementById('news-preview-box').style.display = 'none';
                document.getElementById('news-file-status').textContent = 'Pilih atau seret file kesini';
            }

            document.getElementById('modal-news').style.display = 'flex';
        }

        function closeModalNews() {
            document.getElementById('modal-news').style.display = 'none';
        }

        // Preview Image Upload
        function previewNewsImage(input) {
            const previewBox = document.getElementById('news-preview-box');
            const previewImg = document.getElementById('news-img-preview');
            const statusText = document.getElementById('news-file-status');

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

        // Close Modal ketika klik di luar area card
        window.onclick = function(event) {
            const modal = document.getElementById('modal-news');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>