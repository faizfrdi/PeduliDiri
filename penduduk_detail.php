<?php
  session_start();
  error_reporting(0);
  include "koneksi.php";
  include "atas.php";
  include "func.php";
  if(empty($_SESSION['nik_sess']))
  {
    header("location:form_login.php");
  }
//$nik_login          = $_SESSION['nik_sess'];
//   $nama_lengkap = $_SESSION['nama_lengkap_sess'];
//   $jabatan      = $_SESSION['jabatan_sess'];

  $nik            = $_GET['nik'];

  $sql_profil      ="select * from penduduk where nik = '$nik'";
  $eksekusi_profil = mysqli_query($konek,$sql_profil);
  $data_profil     = mysqli_fetch_array($eksekusi_profil);

  $sql_perjalanan       = "SELECT * FROM `perjalanan` where nik='$nik' order by id_perjalanan desc";
  $eksekusi_perjalanan  = mysqli_query($konek,$sql_perjalanan);
?>
    <div class="container border mt-5 bg-light p-3">
        <h3 class="text-primary"><i class="fa-solid fa-id-card me-2"></i>Detail Penduduk</h3>
        <hr>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary me-2 mb-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <i class="fa-solid fa-pen-to-square me-2"></i>Edit Profil</a>
        </button>
        <a class="btn btn-danger mb-2" href="perjalana_man.php"><i class="fa-solid fa-share-from-square fa-flip-horizontal me-2"></i>Kembali</a>
        <form class="row g-3">
            <div class="col-md-6">
                <label for="inputAddress" class="form-label">Nama Lengkap</label>
                <input type="text" value="<?php echo $data_profil['nama_lengkap']?>" class="form-control" id="inputAddress" disabled>
            </div>
            <div class="col-md-6">
                <label for="inputAddress" class="form-label">Nomor Induk Kewarganegaraan</label>
                <input type="text" value="<?php echo $data_profil['nik']?>" class="form-control" id="inputAddress" disabled>
            </div>
            <div class="col-md-6">
              <label for="inputEmail4" class="form-label">Email</label>
              <input type="email" value="<?php echo $data_profil['email']?>" class="form-control" id="inputEmail4" disabled>
            </div>
            <div class="col-md-6">
              <label for="inputPassword4" class="form-label">Telepon</label>
              <input type="text" class="form-control" id="inputPassword4" value="<?php echo $data_profil['no_telp']?>" disabled>
            </div>
            <!-- <div class="col-12">
              <label for="inputAddress" class="form-label">Tanggal Lahir</label>
              <input type="text" class="form-control" id="inputAddress" placeholder="Jalan Surya Kencana Gg. Kemuning 6 No. 18" disabled>
            </div>
            <div class="col-12">
              <label for="inputAddress2" class="form-label">Address 2</label>
              <input type="text" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor">
            </div> -->
            <div class="col-md-6">
              <label for="inputCity" class="form-label">Tanggal Lahir</label>
              <input type="text" value="<?php echo $data_profil['tgl_lahir']?>" class="form-control" id="inputCity" disabled>
            </div>
            <div class="col-md-6">
              <label for="inputCity" class="form-label">Jenis Akun</label>
              <input type="text" value="<?php echo $data_profil['jabatan']?>" class="form-control" id="inputCity" disabled>
            </div>
            
            
          </form>
    </div>
    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-primary" id="exampleModalLabel"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Profil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3 needs-validation" novalidate action="edit.php" method="POST">
                <div class="mb-3">
                    <label class="form-label" for="validationCustom01"><i class="fa-solid fa-id-card me-2"></i>Nomor Induk Kewarganegaraan</label>
                    <input type="text" name="nik" class="form-control" id="validationCustom01" value="<?php echo $data_profil['nik'];?>" required >
                    <input type="hidden" name="nik_awal" class="form-control" id="validationCustom01" value="<?php echo  $data_profil['nik'];?>">
                    <div class="invalid-feedback">
                    Tolong isi
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom02"><i class="fa-solid fa-signature me-2"></i>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" id="validationCustom02" value="<?php echo $data_profil['nama_lengkap'];?>" required>
                    <div class="invalid-feedback">
                    Tolong isi
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom03"><i class="fa-solid fa-location-arrow me-2"></i>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control" id="validationCustom03" value="<?php echo $data_profil['tgl_lahir'];?>" required>
                    <div class="invalid-feedback">
                    Tolong isi
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom04"><i class="fa-solid fa-at me-2"></i>Email</label>
                    <input type="email" class="form-control" name="email" id="validationCustom04" value="<?php echo $data_profil['email'];?>" required>
                    <div class="invalid-feedback">
                    Tolong isi
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom05"><i class="fa-solid fa-phone me-2"></i>Nomor Telepon</label>
                    <input type="text" name="no_telp" class="form-control" id="validationCustom05" value="<?php echo $data_profil['no_telp']?>" required>
                    <div class="invalid-feedback">
                    Tolong isi
                    </div>
                </div>
              <button type="submit" class="btn btn-primary mb-4 me-2 form-control">
                <i class="fa-solid fa-pen-to-square me-2"></i>Edit Profil
              </button>
            </form>
          </div>
    </div>
  </div>
</div>
<?php
include "bawah.php";
?>