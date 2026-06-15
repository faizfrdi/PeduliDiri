<?php
  session_start();
  error_reporting(0);
  include "koneksi.php";
  include "atas.php";
  include "func.php";
  if(empty($_SESSION['nik_sess']))
  {
    header("location:dashboard.php");
  }
  $nik          = $_SESSION['nik_sess'];
  $nama_lengkap = $_SESSION['nama_lengkap_sess'];
  $jabatan      = $_SESSION['jabatan_sess'];

  $tanggal = date('Y-m-d');
  $hari    = date('D');

  $tanggal1 = $_POST['tanggal1'];
  $tanggal2 = $_POST['tanggal2'];

  if(empty($tanggal1))
  {
    $sql_perjalanan       = "SELECT * FROM `perjalanan` where nik='$nik' order by id_perjalanan desc";
  }
  else
  {
    $sql_perjalanan       = "SELECT * FROM `perjalanan` where nik='$nik' and tanggal between '$tanggal1' and '$tanggal2' order by id_perjalanan desc";
  }
  
  $eksekusi_perjalanan  = mysqli_query($konek,$sql_perjalanan);
?>

    <div class="container border mt-5 bg-light p-3 konten">
        <h3 class="text-primary"><i class="fa-solid fa-clock-rotate-left me-2"></i>Riwayat Perjalanan</h3>
        <hr>
        <div class="border p-2 mb-2">
            &nbsp;
            <form action="history.php" method="POST">
                Tampilkan data mulai 
                <input type="date" name="tanggal1" class=""> 
                sampai dengan
                <input type="date" name="tanggal2">
                <input type="submit" value="Cari" class="btn btn-primary">
            </form>
        </div>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="fa-solid fa-square-plus me-2"></i> Tambah Data Perjalanan
        </button>
        <div class="responsive">
          <table id="example" class="table table-hover" style="width:100%">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Tanggal Perjalanan</th>
                  <th scope="col">Lokasi</th>
                  <th scope="col">Waktu</th>
                  <th scope="col">Suhu Tubuh</th>
                  <th scope="col">Saran Sistem</th>
                </tr>
              </thead>
              <tbody>
                <?php
                    $no=1;
                    while($data_history = mysqli_fetch_array($eksekusi_perjalanan))
                    {
                      if($data_history['suhu_tubuh']>37)
                      {
                        $saran = "<span class='text-danger'><i class='fa-solid fa-temperature-high me-2'></i>Suhu Tinggi</span>";
                      }
                      else
                      {
                        $saran = "<span class='text-primary'><i class='fa-solid fa-temperature-low me-2'></i>Suhu Normal</span>";
                      }
                      echo "<tr>";
                      echo "<td>".$no."</td>";
                      echo "<td>".tgl_indo($data_history['tanggal'])."</td>";
                      echo "<td>".strtoupper($data_history['lokasi'])."</td>";
                      echo "<td>".$data_history['waktu']."</td>";
                      echo "<td>".$data_history['suhu_tubuh']."°C</td>";
                      echo "<td>".$saran."</td>";
                      echo "</tr>";
                      $no++;
                    }
                ?>
                
              </tbody>
          </table>
        </div>
        
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title text-primary" id="exampleModalLabel"><i class="fa-solid fa-square-plus me-2"></i>Formulir Tambah Perjalanan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="perjalanan_tambah.php" method="POST">
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label"><i class="fa-solid fa-location-pin me-2"></i>Lokasi yang Dikunjungi</label>
                      <input type="text" name="lokasi" class="form-control" required>
                      
                    </div>
                    <div class="mb-3">
                      <label for="exampleInputPassword1" class="form-label"><i class="fa-solid fa-clock me-2"></i>Waktu</label>
                      <input type="time" name="waktu" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label"><i class="fa-solid fa-temperature-empty me-2"></i>Suhu Tubuh</label>
                        <input type="number" name="suhu_tubuh" class="form-control">
                      </div>
                   
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-circle-plus me-2"></i>Tambahkan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa-solid fa-xmark me-2"></i>Tidak Jadi</button>
                </form>
            </div>
            
        </div>
        </div>
    </div>
<?php
include "bawah.php";
?>