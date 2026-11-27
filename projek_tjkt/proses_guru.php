<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// 1. Aksi Hapus Data Guru
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    
    // Ambil data foto lama untuk dihapus dari folder
    $q = mysqli_query($conn, "SELECT foto FROM tb_guru WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
    if ($data && !empty($data['foto']) && file_exists('uploads/' . $data['foto'])) {
        unlink('uploads/' . $data['foto']);
    }

    mysqli_query($conn, "DELETE FROM tb_guru WHERE id='$id'");
    header("Location: aprofile.php");
    exit;
}

// 2. Aksi Simpan (Tambah Baru atau Edit) Data Guru
if (isset($_POST['simpan_guru'])) {
    $id_guru = $_POST['id_guru'];
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $riwayat = mysqli_real_escape_string($conn, $_POST['riwayat']);

    $nama_foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $file_name = $_FILES['foto']['name'];
        $tmp_name  = $_FILES['foto']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $ekstensi_boleh = ['png', 'jpg', 'jpeg'];

        if (in_array($ekstensi, $ekstensi_boleh)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            $nama_foto = uniqid() . '.' . $ekstensi;
            move_uploaded_file($tmp_name, 'uploads/' . $nama_foto);
        }
    }

    if ($id_guru == '') {
        // Query Tambah Data Baru
        $query = "INSERT INTO tb_guru (foto, nama, jabatan, riwayat) VALUES ('$nama_foto', '$nama', '$jabatan', '$riwayat')";
        mysqli_query($conn, $query);
    } else {
        // Query Edit Data
        if ($nama_foto != '') {
            // Hapus foto lama jika ada upload foto baru
            $q = mysqli_query($conn, "SELECT foto FROM tb_guru WHERE id='$id_guru'");
            $data = mysqli_fetch_assoc($q);
            if ($data && !empty($data['foto']) && file_exists('uploads/' . $data['foto'])) {
                unlink('uploads/' . $data['foto']);
            }

            $query = "UPDATE tb_guru SET foto='$nama_foto', nama='$nama', jabatan='$jabatan', riwayat='$riwayat' WHERE id='$id_guru'";
        } else {
            $query = "UPDATE tb_guru SET nama='$nama', jabatan='$jabatan', riwayat='$riwayat' WHERE id='$id_guru'";
        }
        mysqli_query($conn, $query);
    }

    header("Location: aprofile.php");
    exit;
}
?>