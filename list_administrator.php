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

  $sql_penduduk       = "SELECT * FROM `penduduk` where jabatan = 'admin'";
  $eksekusi_penduduk  = mysqli_query($konek,$sql_penduduk);
?>
    <div class="container border mt-5 bg-light p-3">
        <h3 class="text-primary"><i class="fa-solid fa-user-gear me-2"></i>List Administrator</h3>
        <hr>
        <div class="border p-2 mb-2">
            &nbsp;
            <p class="fw-bold">Hari ini : 
              <?php
                echo hari_indo($hari);
                echo ", ";
                echo tgl_indo($tanggal);
              ?>
            </p>
        </div>
        
        <!-- Button trigger modal -->
        <!-- <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="fa-solid fa-square-plus me-2"></i> Tambah Data Penduduk
        </button> -->
        <table id="example" class="table table-striped" style="width:100%">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">NIK</th>
                <th scope="col">Nama Lengkap</th>
                <th scope="col">Tanggal Lahir</th>
                
              </tr>
            </thead>
            <tbody>

              <?php
                  $no =1;
                  while($data_penduduk = mysqli_fetch_array($eksekusi_penduduk))
                  {
                    echo "<tr>";
                    echo "<th>".$no."</th>";
                    echo "<td>".$data_penduduk['nik']."</td>";
                    echo "<td>".strtoupper($data_penduduk['nama_lengkap'])."</td>";
                    echo "<td>".tgl_indo($data_penduduk['tgl_lahir'])."</td>";
                    echo "</tr>";
                    $no++;
                  }
              ?>
              
              
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title text-primary" id="exampleModalLabel"><i class="fa-solid fa-square-plus me-2"></i>Formulir Tambah Penduduk</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="penduduk_daftar.php" method="POST">
                  <div class="mb-3">
                    <label class="form-label"><i class="fa-solid fa-id-card me-2"></i>Nomor Induk Kewarganegaraan</label>
                    <input type="text" name="nik" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label"><i class="fa-solid fa-signature me-2"></i>Nama Lengkap</label>
                      <input type="text" name="nama_lengkap" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label"><i class="fa-solid fa-location-arrow me-2"></i>Tanggal Lahir</label>
                      <input type="date" name="tgl_lahir" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label"><i class="fa-solid fa-at me-2"></i>Email</label>
                      <input type="email" class="form-control" name="email" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label"><i class="fa-solid fa-phone me-2"></i>Nomor Telepon</label>
                      <input type="text" name="no_telp" class="form-control" required>
                  </div>
                  
                  
                  <button type="submit" class="btn btn-primary rounded-pill" style="width: 100%;"><i class="fa-solid fa-user-plus me-2"></i>Daftar</button><br>
                
              </form>
            </div>
            
        </div>
        </div>
    </div>
    
<?php
include "bawah.php";
?>