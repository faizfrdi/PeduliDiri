<?php
    session_start();
    include "koneksi.php";

    $nik_awal      = $_POST['nik_awal'];
    $nik           = $_POST['nik'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $tgl_lahir     = $_POST['tgl_lahir'];
    $email         = $_POST['email'];
    $no_telp       = $_POST['no_telp'];

    $sql_edit   ="UPDATE `penduduk` SET `nik` = '$nik', `nama_lengkap` = '$nama_lengkap', `tgl_lahir` = '$tgl_lahir', `email` = '$email', `no_telp` = '$no_telp' WHERE `penduduk`.`nik` = '$nik_awal'";
    $eks_edit   =mysqli_query($konek,$sql_edit);
    header("location:penduduk_man.php"); 
    ?>