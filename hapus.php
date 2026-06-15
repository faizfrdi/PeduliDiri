<?php
session_start();
include "koneksi.php";

$nik    =$_GET['nik'];

$sql_hapus ="DELETE FROM `penduduk` WHERE `penduduk`.`nik` = '$nik'";
$eks_hapus =mysqli_query($konek,$sql_hapus);
header('location:penduduk_man.php')
?>