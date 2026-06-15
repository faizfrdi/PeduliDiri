<?php
    session_start();
    include "koneksi.php";

    //pastikan semua variabel yang akan digunakan sampai ke sini
    //variabel = nik dan tanggal lahir

    $nik = $_POST['nik'];
    $tgl_lahir = $_POST['tgl_lahir'];

    $sql_login = "select * from penduduk where nik='$nik' and tgl_lahir='$tgl_lahir'";
    $eksekusi_sql_login = mysqli_query($konek, $sql_login);
    $jml_baris = mysqli_num_rows($eksekusi_sql_login);
    if($jml_baris>0)
    {
        $data_login = mysqli_fetch_array($eksekusi_sql_login);
        $_SESSION['nik_sess']          = $data_login['nik'];
        $_SESSION['nama_lengkap_sess'] = $data_login['nama_lengkap'];
        $_SESSION['jabatan_sess']           = $data_login['jabatan'];
        header("location:beranda.php");
    }
    else
    {
        header("location:dashboard.php");
    }
?>