<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Fetch data profil
$q_profile = mysqli_query($conn, "SELECT * FROM tb_profile LIMIT 1");
$profile = mysqli_fetch_assoc($q_profile);

// Fetch data guru
$q_guru = mysqli_query($conn, "SELECT * FROM tb_guru ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/aprofile.css">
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
                    <li><a href="aprofile.php" class="active">Profil</a></li>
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
                <h2 class="page-title">Profil</h2>

                <form action="proses_profile.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="form-group">
                        <label>Deskripsi Jurusan</label>
                        <input type="text" name="deskripsi_jurusan" value="<?= htmlspecialchars($profile['deskripsi_jurusan'] ?? ''); ?>">
                    </div>

                    <!-- Bukti Prestasi dengan Preview Gambar -->
                    <div class="file-group">
                        <label class="file-label">Bukti Prestasi :</label>
                        <label for="bukti-prestasi" class="btn-pilih-file">Pilih File</label>
                        <input type="file" id="bukti-prestasi" name="bukti_prestasi" hidden onchange="previewPrestasi(this)">
                        <span id="status-prestasi" class="file-status"><?= !empty($profile['bukti_prestasi']) ? $profile['bukti_prestasi'] : 'Tidak ada file terpilih'; ?></span>
                        
                        <!-- Preview Gambar Kecil -->
                        <img id="preview-bukti" class="logo-preview-small" src="<?= !empty($profile['bukti_prestasi']) ? 'uploads/' . $profile['bukti_prestasi'] : ''; ?>" style="<?= !empty($profile['bukti_prestasi']) ? 'display:inline-block;' : ''; ?>" alt="Preview Bukti">
                    </div>

                    <div class="form-group">
                        <label>Fasilitas 1</label>
                        <input type="text" name="fasilitas_1" value="<?= htmlspecialchars($profile['fasilitas_1'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Fasilitas 2</label>
                        <input type="text" name="fasilitas_2" value="<?= htmlspecialchars($profile['fasilitas_2'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Fasilitas 3</label>
                        <input type="text" name="fasilitas_3" value="<?= htmlspecialchars($profile['fasilitas_3'] ?? ''); ?>">
                    </div>

                    <!-- Tombol Tambah Data Guru -->
                    <div class="tambah-wrapper">
                        <button type="button" class="btn-tambah" onclick="openModalGuru()">Tambah Data Guru</button>
                    </div>

                    <!-- TABEL DATA GURU -->
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Guru</th>
                                    <th>Jabatan</th>
                                    <th>Riwayat</th>
                                    <th>Aksi/opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if(mysqli_num_rows($q_guru) > 0):
                                    while($guru = mysqli_fetch_assoc($q_guru)): 
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($guru['nama']); ?></td>
                                    <td><?= htmlspecialchars($guru['jabatan']); ?></td>
                                    <td class="riwayat-cell">
                                        <!-- Memanggil modal riwayat agar tidak stuck/terpotong -->
                                        <span class="link-selengkapnya" onclick="showRiwayatModal(<?= htmlspecialchars(json_encode($guru['riwayat']), ENT_QUOTES, 'UTF-8'); ?>)">Selengkapnya....</span>
                                    </td>
                                    <td class="text-center action-btns">
                                        <button type="button" class="btn-edit" onclick="editGuru(<?= htmlspecialchars(json_encode($guru), ENT_QUOTES, 'UTF-8'); ?>)">Edit</button>
                                        <a href="proses_guru.php?aksi=hapus&id=<?= $guru['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data guru.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tombol Simpan Profil Utama -->
                    <div class="form-action">
                        <button type="submit" name="simpan_profil" class="btn-simpan">Simpan</button>
                    </div>

                </form>
            </div>
        </main>

    </div>

    <!-- MODAL LIHAT RIWAYAT LENGKAP -->
            <div id="modal-riwayat" class="modal-overlay">
                <div class="modal-card" style="max-width: 450px; text-align: center;">
                    <h2 class="modal-title">Riwayat / Biografi</h2>
                    <p id="modal-riwayat-text" style="font-size: 14px; color: #475569; line-height: 1.6; max-height: 200px; overflow-y: auto; background: #f8fafc; padding: 15px; border-radius: 12px; margin-bottom: 25px; text-align: left; word-break: break-word; overflow-wrap: anywhere;"></p>
                    <button type="button" class="btn-simpan" onclick="closeRiwayatModal()">Tutup</button>
                </div>
            </div>

    <!-- MODAL EDIT / TAMBAH DATA GURU -->
    <div id="modal-guru" class="modal-overlay">
        <div class="modal-card">
            <h2 class="modal-title">Data Guru</h2>
            
            <form action="proses_guru.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_guru" id="modal-id">

                <div class="foto-upload-group">
                    <label class="foto-label">Foto Profil</label>
                    <label for="foto-guru" class="btn-pilih-file">Pilih File</label>
                    <input type="file" id="foto-guru" name="foto" hidden onchange="previewImage(this)">
                    
                    <div class="avatar-preview">
                        <img id="img-preview" src="assets/img/default-avatar.jpg" alt="Preview Foto">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama :</label>
                        <input type="text" name="nama" id="modal-nama" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan :</label>
                        <input type="text" name="jabatan" id="modal-jabatan" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Riwayat :</label>
                    <input type="text" name="riwayat" id="modal-riwayat" required>
                </div>

                <div class="modal-action">
                    <button type="submit" name="simpan_guru" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Preview Bukti Prestasi
        function previewPrestasi(input) {
            const statusSpan = document.getElementById('status-prestasi');
            const previewImg = document.getElementById('preview-bukti');
            
            if (input.files && input.files[0]) {
                statusSpan.textContent = input.files[0].name;
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'inline-block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                statusSpan.textContent = 'Tidak ada file terpilih';
                previewImg.style.display = 'none';
            }
        }

        // Preview Image Modal Guru
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('img-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Modal Data Guru Logic
        function openModalGuru() {
            document.getElementById('modal-id').value = '';
            document.getElementById('modal-nama').value = '';
            document.getElementById('modal-jabatan').value = '';
            document.getElementById('modal-riwayat').value = '';
            document.getElementById('img-preview').src = 'assets/img/default-avatar.jpg';
            document.getElementById('modal-guru').style.display = 'flex';
        }

        function editGuru(data) {
            document.getElementById('modal-id').value = data.id;
            document.getElementById('modal-nama').value = data.nama;
            document.getElementById('modal-jabatan').value = data.jabatan;
            document.getElementById('modal-riwayat').value = data.riwayat;
            document.getElementById('img-preview').src = data.foto ? 'uploads/' + data.foto : 'assets/img/default-avatar.jpg';
            document.getElementById('modal-guru').style.display = 'flex';
        }

        // Modal Riwayat Logic (Supaya tidak stuck)
        function showRiwayatModal(text) {
            document.getElementById('modal-riwayat-text').textContent = text;
            document.getElementById('modal-riwayat').style.display = 'flex';
        }

        function closeRiwayatModal() {
            document.getElementById('modal-riwayat').style.display = 'none';
        }

        // Close Modal Saat Klik Luar Box
        window.onclick = function(event) {
            const modalGuru = document.getElementById('modal-guru');
            const modalRiwayat = document.getElementById('modal-riwayat');
            if (event.target === modalGuru) {
                modalGuru.style.display = 'none';
            }
            if (event.target === modalRiwayat) {
                modalRiwayat.style.display = 'none';
            }
        }
    </script>
</body>
</html>