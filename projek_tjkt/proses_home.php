<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama_jurusan  = mysqli_real_escape_string($conn, $_POST['nama_jurusan']);
    $nama_instansi = mysqli_real_escape_string($conn, $_POST['nama_instansi']);
    $link_instansi = 'https://smkn1kawali.sch.id/'; // Diatur default ke website resmi sekolah
    $keunggulan_1  = mysqli_real_escape_string($conn, $_POST['keunggulan_1']);
    $keunggulan_2  = mysqli_real_escape_string($conn, $_POST['keunggulan_2']);
    $keunggulan_3  = mysqli_real_escape_string($conn, $_POST['keunggulan_3']);

    function uploadFile($fileInput) {
        if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === 0) {
            $nama_file = $_FILES[$fileInput]['name'];
            $tmp_file  = $_FILES[$fileInput]['tmp_name'];
            $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            $boleh     = ['png', 'jpg', 'jpeg'];

            if (in_array($ekstensi, $boleh)) {
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0777, true);
                }
                $nama_baru = uniqid() . '.' . $ekstensi;
                move_uploaded_file($tmp_file, 'uploads/' . $nama_baru);
                return $nama_baru;
            }
        }
        return '';
    }

    $banner_baru        = uploadFile('banner');
    $logo_jurusan_baru  = uploadFile('logo_jurusan');
    $logo_instansi_baru = uploadFile('logo_instansi');

    $cek = mysqli_query($conn, "SELECT * FROM tb_home LIMIT 1");
    $data_lama = mysqli_fetch_assoc($cek);

    $banner       = ($banner_baru != '') ? $banner_baru : ($data_lama['banner'] ?? '');
    $logo_jurusan = ($logo_jurusan_baru != '') ? $logo_jurusan_baru : ($data_lama['logo_jurusan'] ?? '');
    $logo_instansi= ($logo_instansi_baru != '') ? $logo_instansi_baru : ($data_lama['logo_instansi'] ?? '');

    if (mysqli_num_rows($cek) > 0) {
        $query = "UPDATE tb_home SET 
                    nama_jurusan='$nama_jurusan', 
                    nama_instansi='$nama_instansi', 
                    link_instansi='$link_instansi', 
                    banner='$banner', 
                    logo_jurusan='$logo_jurusan', 
                    logo_instansi='$logo_instansi', 
                    keunggulan_1='$keunggulan_1', 
                    keunggulan_2='$keunggulan_2', 
                    keunggulan_3='$keunggulan_3' 
                  WHERE id=1";
    } else {
        $query = "INSERT INTO tb_home (id, nama_jurusan, nama_instansi, link_instansi, banner, logo_jurusan, logo_instansi, keunggulan_1, keunggulan_2, keunggulan_3) 
                  VALUES (1, '$nama_jurusan', '$nama_instansi', '$link_instansi', '$banner', '$logo_jurusan', '$logo_instansi', '$keunggulan_1', '$keunggulan_2', '$keunggulan_3')";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: ahome.php?status=sukses");
        exit;
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
} else {
    header("Location: ahome.php");
    exit;
}
?>