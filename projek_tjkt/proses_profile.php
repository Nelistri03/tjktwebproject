<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan_profil'])) {
    $deskripsi_jurusan = mysqli_real_escape_string($conn, $_POST['deskripsi_jurusan']);
    $fasilitas_1       = mysqli_real_escape_string($conn, $_POST['fasilitas_1']);
    $fasilitas_2       = mysqli_real_escape_string($conn, $_POST['fasilitas_2']);
    $fasilitas_3       = mysqli_real_escape_string($conn, $_POST['fasilitas_3']);

    // Proses upload file bukti prestasi jika ada
    $bukti_prestasi = '';
    if (isset($_FILES['bukti_prestasi']) && $_FILES['bukti_prestasi']['error'] === 0) {
        $nama_file = $_FILES['bukti_prestasi']['name'];
        $tmp_file  = $_FILES['bukti_prestasi']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $ekstensi_boleh = ['png', 'jpg', 'jpeg', 'pdf'];

        if (in_array($ekstensi, $ekstensi_boleh)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            $bukti_prestasi = uniqid() . '.' . $ekstensi;
            move_uploaded_file($tmp_file, 'uploads/' . $bukti_prestasi);
        }
    }

    // Cek apakah data profil sudah ada di tabel tb_profile
    $cek = mysqli_query($conn, "SELECT * FROM tb_profile LIMIT 1");
    $data_lama = mysqli_fetch_assoc($cek);
    
    // Gunakan file prestasi lama jika tidak ada file baru yang diunggah
    $prestasi_final = ($bukti_prestasi != '') ? $bukti_prestasi : ($data_lama['bukti_prestasi'] ?? '');

    if (mysqli_num_rows($cek) > 0) {
        // UPDATE data profil
        $query = "UPDATE tb_profile SET 
                    deskripsi_jurusan='$deskripsi_jurusan', 
                    bukti_prestasi='$prestasi_final', 
                    fasilitas_1='$fasilitas_1', 
                    fasilitas_2='$fasilitas_2', 
                    fasilitas_3='$fasilitas_3' 
                  WHERE id=1";
    } else {
        // INSERT jika masih kosong
        $query = "INSERT INTO tb_profile (id, deskripsi_jurusan, bukti_prestasi, fasilitas_1, fasilitas_2, fasilitas_3) 
                  VALUES (1, '$deskripsi_jurusan', '$prestasi_final', '$fasilitas_1', '$fasilitas_2', '$fasilitas_3')";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: aprofile.php?status=sukses");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>