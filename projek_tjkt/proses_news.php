<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// 1. Hapus Artikel
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    
    // Hapus file gambar dari folder uploads
    $q = mysqli_query($conn, "SELECT gambar FROM tb_news WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
    if ($data && !empty($data['gambar']) && file_exists('uploads/' . $data['gambar'])) {
        unlink('uploads/' . $data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM tb_news WHERE id='$id'");
    header("Location: anews.php");
    exit;
}

// 2. Simpan (Tambah / Edit) Artikel
if (isset($_POST['simpan_news'])) {
    $id_news   = $_POST['id_news'];
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tanggal   = date('Y-m-d');

    $nama_gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $file_name = $_FILES['gambar']['name'];
        $tmp_name  = $_FILES['gambar']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $boleh     = ['png', 'jpg', 'jpeg'];

        if (in_array($ekstensi, $boleh)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            $nama_gambar = uniqid() . '.' . $ekstensi;
            move_uploaded_file($tmp_name, 'uploads/' . $nama_gambar);
        }
    }

    if ($id_news == '') {
        // Query Tambah Data
        $query = "INSERT INTO tb_news (gambar, judul, deskripsi, tanggal) VALUES ('$nama_gambar', '$judul', '$deskripsi', '$tanggal')";
    } else {
        // Query Edit Data
        if ($nama_gambar != '') {
            // Hapus gambar lama jika mengunggah gambar baru
            $q = mysqli_query($conn, "SELECT gambar FROM tb_news WHERE id='$id_news'");
            $data = mysqli_fetch_assoc($q);
            if ($data && !empty($data['gambar']) && file_exists('uploads/' . $data['gambar'])) {
                unlink('uploads/' . $data['gambar']);
            }

            $query = "UPDATE tb_news SET gambar='$nama_gambar', judul='$judul', deskripsi='$deskripsi' WHERE id='$id_news'";
        } else {
            $query = "UPDATE tb_news SET judul='$judul', deskripsi='$deskripsi' WHERE id='$id_news'";
        }
    }

    if (mysqli_query($conn, $query)) {
        header("Location: anews.php?status=sukses");
        exit;
    } else {
        echo "Gagal menyimpan artikel: " . mysqli_error($conn);
    }
}
?>