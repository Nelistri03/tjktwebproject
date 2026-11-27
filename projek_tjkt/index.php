<?php
include 'koneksi.php';

// Ambil data beranda dari tabel tb_home
$q_home = mysqli_query($conn, "SELECT * FROM tb_home LIMIT 1");
$h = mysqli_fetch_assoc($q_home);
$q_contact_main = mysqli_query($conn, "SELECT * FROM tb_contact WHERE id=1");
$cm = mysqli_fetch_assoc($q_contact_main); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= !empty($h['nama_jurusan']) ? htmlspecialchars($h['nama_jurusan']) : 'TKJ SMKN 1 Kawali'; ?></title>
    <link rel="stylesheet" href="assets/css/stindex.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Latar Belakang Vektor -->
    <div class="bg-shape"></div>

    <!-- Area Navbar -->
    <nav class="navbar">
        <div class="nav-logo">
            <!-- Logo Instansi (Dinamis dari DB) -->
            <img src="<?= (!empty($h['logo_instansi']) && file_exists('uploads/' . $h['logo_instansi'])) ? 'uploads/' . $h['logo_instansi'] : 'assets/img/logo smkn.png'; ?>" alt="Logo Instansi">
            
            <!-- Logo Jurusan (Dinamis dari DB) -->
            <img src="<?= (!empty($h['logo_jurusan']) && file_exists('uploads/' . $h['logo_jurusan'])) ? 'uploads/' . $h['logo_jurusan'] : 'assets/img/logo tkj.png'; ?>" alt="Logo Jurusan">
        </div>

        <div class="nav-menu">
            <a href="#beranda">Beranda</a>
            <span class="pemisah">|</span>
            <a href="#profil">Profil</a>
            <span class="pemisah">|</span>
            <a href="#artikel">Artikel</a>
            <span class="pemisah">|</span>
            <a href="#galeri">Galeri</a>
            <span class="pemisah">|</span>
            <a href="#kontak">Kontak</a>
        </div>

        <div class="nav-login">
            <a href="login.php">Masuk</a> 
        </div>
    </nav>

    <!-- HERO SECTION -->
    <div class="hero-container" id="beranda">
        <div class="hero-left">
            <!-- Judul Nama Jurusan (Dinamis) -->
            <?php if (!empty($h['nama_jurusan'])): ?>
                <h1><?= htmlspecialchars($h['nama_jurusan']); ?></h1>
            <?php else: ?>
                <h1>Teknik <span>Komputer</span><br>&<span> Jaringan</span></h1>
            <?php endif; ?>

            <p>Merakit Jaringan Membangun Masa Depan</p>
            
            <!-- 3 Keunggulan (Dinamis dari DB) -->
            <div class="hero-features">
                <div class="feature-box">
                    <i class="fa-solid fa-network-wired text-icon"></i>
                    <span><?= !empty($h['keunggulan_1']) ? htmlspecialchars($h['keunggulan_1']) : 'Praktik mini ISP secara mandiri'; ?></span>
                </div>
                <div class="feature-box">
                    <i class="fa-solid fa-award text-icon"></i>
                    <span><?= !empty($h['keunggulan_2']) ? htmlspecialchars($h['keunggulan_2']) : 'Lulus dibekali sertifikat BNSP'; ?></span>
                </div>
                <div class="feature-box">
                    <i class="fa-solid fa-briefcase text-icon"></i>
                    <span><?= !empty($h['keunggulan_3']) ? htmlspecialchars($h['keunggulan_3']) : 'Siap kerja sebagai teknisi & staff NOC'; ?></span>
                </div>
            </div>
        </div>

        <div class="hero-right">
            <!-- Banner Utama Lingkaran Bulat (Dinamis) -->
            <div class="hero-image-circle">
                <img src="<?= (!empty($h['banner']) && file_exists('uploads/' . $h['banner'])) ? 'uploads/' . $h['banner'] : 'assets/img/sekolah.jpeg'; ?>" alt="Banner Sekolah">
            </div>

            <!-- Link Web Sekolah (Dinamis & Berfungsi) -->
            <a href="<?= !empty($h['link_instansi']) ? htmlspecialchars($h['link_instansi']) : 'https://fathschool.smkn1kawali.sch.id/aboutschool'; ?>" target="_blank" class="btn-web-sekolah">
                Lihat Website Sekolah
            </a> 
        </div>
    </div>

    <!-- SECTION PROFIL & FASILITAS -->
    <section class="section-profil" id="profil">
        
        <!-- Badge Profil Pojok Kanan Atas -->
        <div class="badge-wrapper">
            <span class="badge-profil">Profil</span>
        </div>

        <!-- BARIS 1: Judul Perjalanan (Kiri) & Paragraf (Kanan) -->
        <div class="row-perjalanan">
            <div class="perjalanan-title">
                <h2>Perjalanan Kami<br>mencetak Ahli<br>Jaringan</h2>
            </div>
            <div class="perjalanan-desc">
                <p>
                    Jurusan Teknik Komputer dan Jaringan (TKJ) SMKN 1 Kawali resmi berdiri pada 18 Juli 2005 di awal tahun ajaran baru. Jurusan ini didirikan sebagai salah satu program keahlian favorit untuk merespons pesatnya perkembangan teknologi informasi serta tingginya kebutuhan tenaga kerja profesional di bidang jaringan. Sejak awal berdiri, TKJ dirancang untuk mencetak lulusan yang tidak hanya menguasai teori, tetapi juga memiliki keterampilan praktis dalam mengelola infrastruktur internet agar siap bersaing secara langsung di Dunia Usaha dan Dunia Industri (DU/DI).
                </p>
            </div>
        </div>

        <!-- BARIS 2: 3 Card (Kiri) & Judul Fasilitas (Kanan) -->
        <div class="row-fasilitas">
            <!-- 3 Card di Sisi Kiri -->
            <div class="fasilitas-cards">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <i class="fa-solid fa-desktop"></i>
                    </div>
                    <h3>5 Lab Komputer Utama</h3>
                    <p>Memiliki 5 laboratorium komputer lengkap dengan 50 unit PC per lab untuk mendukung sistem praktik berbasis kelompok.</p>
                </div>

                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <i class="fa-solid fa-server"></i>
                    </div>
                    <h3>Infrastruktur Mini ISP</h3>
                    <p>Laboratorium dan perangkat jaringan tempat siswa praktik mengelola layanan internet sekolah secara langsung.</p>
                </div>

                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>
                    <h3>Perangkat Routing/Network</h3>
                    <p>Peralatan jaringan modern untuk praktik cabling, konfigurasi MikroTik dan persiapan Sertifikasi BNSP Junior Network Administrator.</p>
                </div>
            </div>

            <!-- Judul Fasilitas di Sisi Kanan -->
            <div class="fasilitas-title">
                <h2>Fasilitas Utama Kami<br>Dalam Menunjang<br>Keahlian</h2>
            </div>
        </div>

    </section>

    <!-- SECTION SOSOK GURU, SERTIFIKASI & KARIR -->
    <section class="section-sosok-karir" id="profil">
        
        <!-- BAGIAN 1: SOSOK DIBALIK KEAHLIAN KAMI (SLIDER GURU) -->
        <div class="guru-container-wrapper">
            <div class="guru-info-box">
                <h2>Sosok Dibalik<br>Keahlian Kami</h2>
                <p>Tenaga pendidik professional yang siap membimbing dan mengasah siswa di bidang IT & Jaringan</p>
                <div class="slider-nav-btns">
                    <button type="button" id="slide-left" class="btn-slider"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" id="slide-right" class="btn-slider"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>

            <!-- List Data Guru yang bisa digeser (Horizontal Scroll) -->
            <div class="guru-slider" id="guruSlider">
                <?php
                $q_guru = mysqli_query($conn, "SELECT * FROM tb_guru ORDER BY id ASC");
                if (mysqli_num_rows($q_guru) > 0) {
                    while ($g = mysqli_fetch_assoc($q_guru)) {
                        $foto_guru = (!empty($g['foto']) && file_exists('uploads/' . $g['foto'])) ? 'uploads/' . $g['foto'] : 'assets/img/default-avatar.jpg';
                ?>
                        <div class="guru-card">
                            <div class="guru-foto">
                                <img src="<?= $foto_guru; ?>" alt="<?= htmlspecialchars($g['nama']); ?>">
                            </div>
                            <div class="guru-detail">
                                <h3><?= htmlspecialchars($g['nama']); ?></h3>
                                <span class="guru-jabatan"><?= htmlspecialchars($g['jabatan']); ?></span>
                                <p><?= htmlspecialchars($g['riwayat']); ?></p>
                            </div>
                        </div>
                <?php 
                    }
                } else {
                    // Data dummy default jika database guru masih kosong
                ?>
                    <div class="guru-card">
                        <div class="guru-foto"><img src="assets/img/default-avatar.jpg" alt="Guru"></div>
                        <div class="guru-detail">
                            <h3>UUS Surahman</h3>
                            <p>Peralatan jaringan modern untuk praktik cabling</p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- BAGIAN 2 & 3: SERTIFIKASI & KARIR LULUSAN -->
        <?php
        $q_prof = mysqli_query($conn, "SELECT * FROM tb_profile LIMIT 1");
        $prof = mysqli_fetch_assoc($q_prof);
        ?>
        <div class="sertifikasi-karir-container">
            <!-- Kolom Kiri: Sertifikasi -->
            <div class="box-info-dark">
                <h2>Sertifikasi</h2>
                <ul class="list-info">
                    <li>
                        <strong>BNSP/LSP-P1 (Sertifikasi Nasional)</strong>
                        <p><?= !empty($prof['deskripsi_sertifikasi_1']) ? htmlspecialchars($prof['deskripsi_sertifikasi_1']) : 'Sertifikasi kompetensi nasional dari Badan Nasional Sertifikasi Profesi untuk skema Junior Network Administrator.'; ?></p>
                    </li>
                    <li>
                        <strong>MTCNA (MikroTik Academy)</strong>
                        <p><?= !empty($prof['deskripsi_sertifikasi_2']) ? htmlspecialchars($prof['deskripsi_sertifikasi_2']) : 'Lisensi internasional MikroTik Certified Network Associate untuk validasi keahlian konfigurasi jaringan.'; ?></p>
                    </li>
                    <li>
                        <strong>Cisco Networking Academy</strong>
                        <p>Pengakuan kualifikasi dasar routing, switching, serta infrastruktur jaringan internet berstandar global.</p>
                    </li>
                    <li>
                        <strong>Sertifikasi Industri & PKL</strong>
                        <p>Penilaian dan sertifikat pengalaman kerja yang diterbitkan langsung oleh perusahaan mitra tempat siswa PKL.</p>
                    </li>
                </ul>
            </div>

            <!-- Kolom Tengah: Foto Bukti Prestasi / Kegiatan -->
            <div class="box-foto-tengah">
                <img src="<?= (!empty($prof['bukti_prestasi']) && file_exists('uploads/' . $prof['bukti_prestasi'])) ? 'uploads/' . $prof['bukti_prestasi'] : 'assets/img/sekolah.jpeg'; ?>" alt="Bukti Prestasi / Kegiatan">
            </div>

            <!-- Kolom Kanan: Karir Lulusan -->
            <div class="box-info-dark">
                <h2>Karir Lulusan</h2>
                <ul class="list-info">
                    <li>
                        <strong>Junior Network Administrator</strong>
                        <p>Mengelola, mengonfigurasi, dan merawat jaringan komputer (LAN/WAN, Router MikroTik, & Switch) di instansi atau perusahaan.</p>
                    </li>
                    <li>
                        <strong>IT Support & Helpdesk Specialist</strong>
                        <p>Menangani troubleshooting perangkat lunak & keras, maintenance komputer, serta membantu kendala teknis operasional harian.</p>
                    </li>
                    <li>
                        <strong>Teknisi & Fiber Optic Installer</strong>
                        <p>Melakukan penyambungan (splicing), penarikan kabel serat optik, dan instalasi jaringan internet pada penyedia layanan ISP.</p>
                    </li>
                    <li>
                        <strong>Technopreneur (Wirausaha IT)</strong>
                        <p>Membuka usaha mandiri layanan instalasi Wi-Fi/CCTV, perbaikan komputer, atau penyedia jasa jaringan lokal.</p>
                    </li>
                </ul>
            </div>
        </div>

    </section>


    <!-- SCRIPT SEDERHANA UNTUK GESER GURU (HORIZONTAL SCROLL) -->
    <script>
        const slider = document.getElementById('guruSlider');
        document.getElementById('slide-right').addEventListener('click', () => {
            slider.scrollBy({ left: 300, behavior: 'smooth' });
        });
        document.getElementById('slide-left').addEventListener('click', () => {
            slider.scrollBy({ left: -300, behavior: 'smooth' });
        });
    </script>

    <!-- SECTION ARTIKEL / KABAR & CERITA TERKINI -->
    <section class="section-artikel" id="artikel">
        
        <!-- Badge Kanan Atas -->
        <div class="badge-wrapper">
            <span class="badge-artikel">Artikel</span>
        </div>

        <!-- Judul Utama -->
        <h2 class="artikel-title-center">Kabar & Cerita Terkini</h2>

        <?php
        // Hitung jumlah artikel di database
        $q_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_news");
        $count_data = mysqli_fetch_assoc($q_count);
        $total_news = $count_data['total'] ?? 0;
        ?>

        <!-- Sub Header & Counter -->
        <div class="artikel-header-row">
            <div class="badge-counter">
                <span class="counter-num"><?= $total_news; ?></span>
                <span class="counter-text">Pembahasan baru hari ini!</span>
            </div>
        </div>

        <!-- Container Slider Artikel dengan Panah Kiri Kanan -->
        <div class="artikel-slider-wrapper">
            <button type="button" id="art-slide-left" class="btn-art-arrow left"><i class="fa-solid fa-chevron-left"></i></button>

            <div class="artikel-slider" id="artikelSlider">
                <?php
                $q_news = mysqli_query($conn, "SELECT * FROM tb_news ORDER BY id DESC");
                if (mysqli_num_rows($q_news) > 0) {
                    while ($n = mysqli_fetch_assoc($q_news)) {
                        $gambar_news = (!empty($n['gambar']) && file_exists('uploads/' . $n['gambar'])) ? 'uploads/' . $n['gambar'] : 'assets/img/sekolah.jpeg';
                ?>
                        <div class="artikel-card">
                            <div class="artikel-img-box">
                                <img src="<?= $gambar_news; ?>" alt="<?= htmlspecialchars($n['judul']); ?>">
                            </div>
                            <div class="artikel-content-box">
                                <h3><?= htmlspecialchars(mb_strimwidth($n['judul'], 0, 30, "...")); ?></h3>
                                <p><?= htmlspecialchars($n['deskripsi']); ?></p>
                                <span class="link-selengkapnya-art" onclick="showNewsModal(<?= htmlspecialchars(json_encode($n), ENT_QUOTES, 'UTF-8'); ?>)">Selengkapnya...</span>
                            </div>
                        </div>
                <?php 
                    }
                } else {
                    // Tampilan default 3 card dummy agar rapi pas DB masih kosong
                    for ($i = 1; $i <= 3; $i++) {
                ?>
                    <div class="artikel-card">
                        <div class="artikel-img-box"><img src="assets/img/sekolah.jpeg" alt="Artikel"></div>
                        <div class="artikel-content-box">
                            <h3>JUDUL PEMBAHASAN</h3>
                            <p>Tenaga pendidik professional yang siap membimbing dan mengasah siswa di bidang IT & Jaringan</p>
                            <span class="link-selengkapnya-art" onclick="showNewsModal({judul:'JUDUL PEMBAHASAN', deskripsi:'Tenaga pendidik professional yang siap membimbing dan mengasah siswa di bidang IT & Jaringan', gambar:''})">Selengkapnya...</span>
                        </div>
                    </div>
                <?php 
                    }
                } 
                ?>
            </div>

            <button type="button" id="art-slide-right" class="btn-art-arrow right"><i class="fa-solid fa-chevron-right"></i></button>
        </div>

    </section>

    <!-- MODAL DETAIL ARTIKEL LENGKAP (Melayang di Tengah Layar) -->
    <div id="modal-detail-news" class="modal-overlay-custom" style="display: none;">
        <div class="modal-card-custom">
            <div style="width: 100%; height: 200px; border-radius: 12px; overflow: hidden; margin-bottom: 15px; background: #e2e8f0;">
                <img id="news-img" src="" alt="Detail Gambar" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <h2 id="news-title" style="font-size: 18px; color: #0f172a; margin-bottom: 10px; font-weight: 800; text-align: center;"></h2>
            <p id="news-desc" style="font-size: 13px; color: #475569; line-height: 1.6; max-height: 180px; overflow-y: auto; background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: justify;"></p>
            <div style="text-align: center;">
                <button type="button" class="btn-tutup-news" onclick="closeNewsModal()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- SCRIPT GESER SLIDER & MODAL ARTIKEL -->
    <script>
        const artSlider = document.getElementById('artikelSlider');
        document.getElementById('art-slide-right').addEventListener('click', () => {
            artSlider.scrollBy({ left: 320, behavior: 'smooth' });
        });
        document.getElementById('art-slide-left').addEventListener('click', () => {
            artSlider.scrollBy({ left: -320, behavior: 'smooth' });
        });

        function showNewsModal(data) {
            document.getElementById('news-title').textContent = data.judul;
            document.getElementById('news-desc').textContent = data.deskripsi;
            document.getElementById('news-img').src = data.gambar ? 'uploads/' + data.gambar : 'assets/img/sekolah.jpeg';
            document.getElementById('modal-detail-news').style.display = 'flex';
        }

        function closeNewsModal() {
            document.getElementById('modal-detail-news').style.display = 'none';
        }

        // Close modal saat klik di luar area card modal
        window.addEventListener('click', function(e) {
            const modal = document.getElementById('modal-detail-news');
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>

    <!-- SECTION GALERI / CERITA DI BALIK LENSA -->
    <section class="section-galeri" id="galeri">
        
        <!-- Badge Kanan Atas -->
        <div class="badge-wrapper">
            <span class="badge-galeri">Galeri</span>
        </div>

        <!-- Judul & Deskripsi Header -->
        <div class="galeri-header-flex">
            <div class="galeri-title-box">
                <h2 class="galeri-main-title">Cerita di Balik<br>Lensa</h2>
            </div>
            <div class="galeri-desc-box">
                <p>Kumpulan dokumentasi kegiatan pembelajaran, serta pameran karya siswa TKJ SMKN 1 Kawali</p>
            </div>
        </div>

        <!-- Grid Dokumentasi Foto -->
        <div class="galeri-grid-container">
            <?php
            $q_gallery = mysqli_query($conn, "SELECT * FROM tb_gallery ORDER BY id DESC");
            if (mysqli_num_rows($q_gallery) > 0) {
                while ($g = mysqli_fetch_assoc($q_gallery)) {
                    $file_path = 'uploads/' . $g['foto'];
                    $foto_galeri = (!empty($g['foto']) && file_exists($file_path)) ? $file_path : 'assets/img/sekolah.jpeg';

                    // Cek Rasio Gambar (Landscape vs Portrait/Kotak)
                    $is_landscape = false;
                    if (file_exists($foto_galeri)) {
                        list($width, $height) = getimagesize($foto_galeri);
                        if ($width > $height) {
                            $is_landscape = true; // Jika foto melebar (landscape)
                        }
                    }
            ?>
                    <div class="galeri-item <?= $is_landscape ? 'galeri-landscape' : ''; ?>">
                        <img src="<?= $foto_galeri; ?>" alt="Dokumentasi Galeri">
                    </div>
            <?php 
                }
            } else {
                // Tampilan foto dummy default jika database galeri masih kosong
                for ($i = 1; $i <= 6; $i++) {
            ?>
                    <div class="galeri-item">
                        <img src="assets/img/sekolah.jpeg" alt="Dokumentasi Galeri">
                    </div>
            <?php 
                }
            } 
            ?>
        </div>

    </section>

    <!-- FOOTER / SECTION KONTAK (SESUAI MOCKUP) -->
    <!-- FOOTER / SECTION KONTAK DINAMIS -->
    <footer class="footer-kontak" id="kontak">
        <div class="footer-container">
            
            <!-- KOLOM 1: LOGO & ALAMAT -->
            <div class="footer-col col-brand">
                <div class="footer-logos">
                    <img src="<?= (!empty($h['logo_instansi']) && file_exists('uploads/' . $h['logo_instansi'])) ? 'uploads/' . $h['logo_instansi'] : 'assets/img/logo tkj.png'; ?>" alt="Logo Sekolah" class="logo-foot">
                    <img src="<?= (!empty($h['logo_jurusan']) && file_exists('uploads/' . $h['logo_jurusan'])) ? 'uploads/' . $h['logo_jurusan'] : 'assets/img/logo tkj.png'; ?>" alt="Logo Jurusan" class="logo-foot">
                </div>
                <h3>Website resmi<br>Jurusan TKJT<br><?= !empty($h['nama_instansi']) ? htmlspecialchars($h['nama_instansi']) : 'SMKN 1 Kawali'; ?></h3>
                <p class="footer-alamat">
                    <?= htmlspecialchars($cm['alamat_lengkap'] ?? 'Jl. Talagasari No. 35, Dusun Pogorsari, Desa Kawalimukti, Kecamatan Kawali, Kabupaten Ciamis, Jawa Barat'); ?>
                </p>
            </div>

            <!-- KOLOM 2: NAVIGASI -->
            <div class="footer-col col-nav">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#profil">Profil</a></li>
                    <li><a href="#artikel">Artikel</a></li>
                    <li><a href="#galeri">Galeri</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>

            <!-- KOLOM 3: HUBUNGI KAMI -->
            <div class="footer-col col-contact">
                <h4>Hubungi Kami</h4>
                <ul class="contact-list">
                    <li><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($cm['email'] ?? 'tkjsmkn1kawali@gmail.com'); ?></li>
                    <li><i class="fa-brands fa-tiktok"></i> <?= htmlspecialchars($cm['tiktok'] ?? '@tkj_k_one'); ?></li>
                    <li><i class="fa-brands fa-instagram"></i> <?= htmlspecialchars($cm['instagram'] ?? '@tkj_smkn1kawali'); ?></li>
                    <li><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($cm['telepon'] ?? '+62 812-3456-7890'); ?></li>
                </ul>
            </div>

            <!-- KOLOM 4: HEADER KANAN & GOOGLE MAPS INTERAKTIF -->
            <div class="footer-col col-map">
                <div class="map-header-text">
                    <h2><?= htmlspecialchars($cm['nama_jurusan_header'] ?? 'Teknik Komputer dan Jaringan'); ?></h2>
                    <span><?= htmlspecialchars($cm['nama_instansi_header'] ?? 'SMK Negeri 1 Kawali'); ?></span>
                </div>
                <div class="map-box">
                    <iframe 
                        src="<?= htmlspecialchars($cm['link_maps'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.018788326261!2d108.3615967748366!3d-7.181498192823616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59e35905d54d%3A0x8e826b8cb798e6c7!2sSMK%20Negeri%201%20Kawali!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid'); ?>" 
                        width="100%" 
                        height="100%" 
                        style="border:0; display:block;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>
    </footer>

    
</body>
</html>