<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan_contact'])) {
    $email                = mysqli_real_escape_string($conn, $_POST['email']);
    $tiktok               = mysqli_real_escape_string($conn, $_POST['tiktok']);
    $instagram            = mysqli_real_escape_string($conn, $_POST['instagram']);
    $telepon              = mysqli_real_escape_string($conn, $_POST['telepon']);
    $nama_jurusan_header  = mysqli_real_escape_string($conn, $_POST['nama_jurusan_header']);
    $nama_instansi_header = mysqli_real_escape_string($conn, $_POST['nama_instansi_header']);
    $link_maps            = mysqli_real_escape_string($conn, $_POST['link_maps']);
    $alamat_lengkap       = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);

    // Cek apakah data ID 1 sudah ada
    $q_check = mysqli_query($conn, "SELECT id FROM tb_contact WHERE id=1");

    if (mysqli_num_rows($q_check) > 0) {
        $query = "UPDATE tb_contact SET 
                    email='$email', 
                    tiktok='$tiktok', 
                    instagram='$instagram', 
                    telepon='$telepon', 
                    nama_jurusan_header='$nama_jurusan_header', 
                    nama_instansi_header='$nama_instansi_header', 
                    link_maps='$link_maps', 
                    alamat_lengkap='$alamat_lengkap' 
                  WHERE id=1";
    } else {
        $query = "INSERT INTO tb_contact (id, email, tiktok, instagram, telepon, nama_jurusan_header, nama_instansi_header, link_maps, alamat_lengkap) 
                  VALUES (1, '$email', '$tiktok', '$instagram', '$telepon', '$nama_jurusan_header', '$nama_instansi_header', '$link_maps', '$alamat_lengkap')";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: acontact.php?status=sukses");
        exit;
    } else {
        echo "Gagal menyimpan kontak: " . mysqli_error($conn);
    }
}
?>