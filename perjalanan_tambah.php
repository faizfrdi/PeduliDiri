<?php
    session_start();
    include "koneksi.php";
    $nik          = $_SESSION['nik_sess'];
    $nama_lengkap = $_SESSION['nama_lengkap_sess'];
    $jabatan      = $_SESSION['jabatan_sess'];

    $lokasi         = $_POST['lokasi'];
    $waktu          = $_POST['waktu'];
    $suhu_tubuh     = $_POST['suhu_tubuh'];
    $tanggal        = date('Y-m-d');

    $sql_tambah_perj = "INSERT INTO `perjalanan` (`id_perjalanan`, `lokasi`, `tanggal`, `waktu`, `suhu_tubuh`, `nik`) 
    VALUES (NULL, '$lokasi', '$tanggal', '$waktu', '$suhu_tubuh', '$nik')";
    $eksekusi_perj = mysqli_query($konek,$sql_tambah_perj);

    if($eksekusi_perj)
    {
        header("location:perjalanan.php");
    }


?>