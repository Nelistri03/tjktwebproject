<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// 1. Hapus Foto Galeri
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    
    // Hapus file fisik dari folder uploads
    $q = mysqli_query($conn, "SELECT foto FROM tb_gallery WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
    if ($data && !empty($data['foto']) && file_exists('uploads/' . $data['foto'])) {
        unlink('uploads/' . $data['foto']);
    }

    mysqli_query($conn, "DELETE FROM tb_gallery WHERE id='$id'");
    header("Location: agallery.php");
    exit;
}

// 2. Simpan Multi Foto Galeri (Banyak Sekaligus)
if (isset($_POST['simpan_gallery'])) {
    $tanggal = date('Y-m-d');

    // Cek apakah ada file yang diunggah
    if (isset($_FILES['foto']) && !empty($_FILES['foto']['name'][0])) {
        $jumlah_file = count($_FILES['foto']['name']);

        for ($i = 0; $i < $jumlah_file; $i++) {
            if ($_FILES['foto']['error'][$i] === 0) {
                $file_name = $_FILES['foto']['name'][$i];
                $tmp_name  = $_FILES['foto']['tmp_name'][$i];
                $ekstensi  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $boleh     = ['png', 'jpg', 'jpeg'];

                if (in_array($ekstensi, $boleh)) {
                    if (!is_dir('uploads')) {
                        mkdir('uploads', 0777, true);
                    }
                    
                    $nama_foto = uniqid() . '_' . $i . '.' . $ekstensi;
                    
                    if (move_uploaded_file($tmp_name, 'uploads/' . $nama_foto)) {
                        // Masukkan setiap foto yang berhasil diunggah ke database
                        $query = "INSERT INTO tb_gallery (foto, tanggal) VALUES ('$nama_foto', '$tanggal')";
                        mysqli_query($conn, $query);
                    }
                }
            }
        }
    }

    header("Location: agallery.php");
    exit;
}
?>