<?php
    // convert file ke bentuk excel
    header("Content-type:application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Data Mahasiswa.xls");
    include "koneksi.php";
    include "func.php";
    $sql_penduduk       = "SELECT * FROM `penduduk`";
    $eksekusi_penduduk  = mysqli_query($konek,$sql_penduduk);
?>
<h3>Data Seluruh Penduduk</h3>
<table border="1">
    <tr>
        <td>No</td>
        <td>Nomor Induk Kewarganegaraan</td>
        <td>Nama Lengkap</td>
        <td>Nomor Teleponn</td>
        <td>Email</td>
        <td>Jabatan</td>
    </tr>
<?php
$no =1;
while($data_penduduk = mysqli_fetch_array($eksekusi_penduduk))
{
  echo "<tr>";
  echo "<th>".$no."</th>";
  echo "<td>".$data_penduduk['nik']."</td>";
  echo "<td>".strtoupper($data_penduduk['nama_lengkap'])."</td>";
  echo "<td>".tgl_indo($data_penduduk['tgl_lahir'])."</td>";
  echo "<td>".$data_penduduk['no_telp']."</td>";
  echo "<td>".$data_penduduk['email']."</td>";
  echo "<td>".$data_penduduk['jabatan']."</td>";
  echo "</tr>";
  $no++;
}
?>

</table>