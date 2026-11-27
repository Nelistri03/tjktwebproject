<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit; 
}

// Ambil data kontak saat ini
$q_contact = mysqli_query($conn, "SELECT * FROM tb_contact WHERE id=1");
$c = mysqli_fetch_assoc($q_contact);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kontak</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/anews.css">
    <style>
        /* CSS Tambahan Presisi Sesuai Mockup Kontak */
        .contact-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 30px;
            margin-top: 25px;
        }

        .contact-field-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .contact-field-group label {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .contact-field-group input,
        .contact-field-group textarea {
            width: 100%;
            padding: 10px 14px;
            background-color: #e2e8f0;
            border: 2px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            color: #1e293b;
            outline: none;
            transition: 0.2s ease-in-out;
            box-sizing: border-radius;
        }

        .contact-field-group input:focus,
        .contact-field-group textarea:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .contact-btn-wrapper {
            text-align: center;
            margin-top: 35px;
        }

        .btn-simpan-contact {
            background-color: #0038ff;
            color: #ffffff;
            border: none;
            padding: 10px 45px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 56, 255, 0.35);
            transition: 0.25s;
        }

        .btn-simpan-contact:hover {
            background-color: #002acc;
            transform: translateY(-2px);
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
                    <li><a href="agallery.php">Galeri</a></li>
                    <li><a href="acontact.php" class="active">Kontak</a></li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <a href="logout.php" class="btn-keluar">Keluar</a>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-content">
            <div class="card-form">
                <h2 class="page-title" style="text-align: center; font-size: 26px; font-weight: 800; color: #001242;">Kontak</h2>

                <form action="proses_contact.php" method="POST">
                    <div class="contact-form-grid">
                        
                        <!-- KOLOM KIRI -->
                        <div class="contact-field-group">
                            <label>Email Jurusan</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($c['email'] ?? ''); ?>" required placeholder="tkjsmkn1kawali@gmail.com">
                        </div>

                        <div class="contact-field-group">
                            <label>Nama Jurusan (Header Map)</label>
                            <input type="text" name="nama_jurusan_header" value="<?= htmlspecialchars($c['nama_jurusan_header'] ?? ''); ?>" required placeholder="Teknik Komputer dan Jaringan">
                        </div>

                        <div class="contact-field-group">
                            <label>Username TikTok</label>
                            <input type="text" name="tiktok" value="<?= htmlspecialchars($c['tiktok'] ?? ''); ?>" required placeholder="@tkj_k_one">
                        </div>

                        <div class="contact-field-group">
                            <label>Nama Instansi (Header Map)</label>
                            <input type="text" name="nama_instansi_header" value="<?= htmlspecialchars($c['nama_instansi_header'] ?? ''); ?>" required placeholder="SMK Negeri 1 Kawali">
                        </div>

                        <div class="contact-field-group">
                            <label>Username Instagram</label>
                            <input type="text" name="instagram" value="<?= htmlspecialchars($c['instagram'] ?? ''); ?>" required placeholder="@tkj_smkn1kawali">
                        </div>

                        <div class="contact-field-group">
                            <label>Link Embed Google Maps (Iframe Src)</label>
                            <input type="text" name="link_maps" value="<?= htmlspecialchars($c['link_maps'] ?? ''); ?>" required placeholder="https://www.google.com/maps/embed?...">
                        </div>

                        <div class="contact-field-group">
                            <label>Nomor Telepon / WhatsApp</label>
                            <input type="text" name="telepon" value="<?= htmlspecialchars($c['telepon'] ?? ''); ?>" required placeholder="+62 812-3456-7890">
                        </div>

                        <div class="contact-field-group">
                            <label>Alamat Lengkap Sekolah</label>
                            <textarea name="alamat_lengkap" rows="2" required placeholder="Jl. Talagasari No. 35..."><?= htmlspecialchars($c['alamat_lengkap'] ?? ''); ?></textarea>
                        </div>

                    </div>

                    <!-- TOMBOL SIMPAN -->
                    <div class="contact-btn-wrapper">
                        <button type="submit" name="simpan_contact" class="btn-simpan-contact">Simpan</button>
                    </div>
                </form>

            </div>
        </main>

    </div>

</body>
</html>