<?php
    include "koneksi.php";
    $nik = $_GET['nik'];
    $jab = $_GET['jab'];

    if($jab == 'penduduk')
    {
        $jabatan = 'admin';
    }
    else{
        $jabatan = 'penduduk';
    }

    $sql_update = "UPDATE `penduduk` SET `jabatan` = '$jabatan' 
    WHERE `penduduk`.`nik` = '$nik'";
    $eksekusi_update = mysqli_query($konek,$sql_update);
    header("location:penduduk_man.php");
?>