<?php
    session_start();
    include "koneksi.php";

    $nik           = $_POST['nik'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $tgl_lahir     = $_POST['tgl_lahir'];
    $email         = $_POST['email'];
    $no_telp       = $_POST['no_telp'];

    $sql_daftar = "INSERT INTO `penduduk` (`nik`, `nama_lengkap`, `no_telp`, `email`, `tgl_lahir`, `jabatan`) 
    VALUES ('$nik', '$nama_lengkap', '$no_telp', '$email', '$tgl_lahir', 'penduduk')";
    $eksekusi_daftar = mysqli_query($konek,$sql_daftar);

    if($eksekusi_daftar)
    {
        if(!empty($_SESSION['nik_sess']))
        {
            header("location:penduduk_man.php");    
        }
        else
        {
            header("location:dashboard.php");
        }
        
    }
?>