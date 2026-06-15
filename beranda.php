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

    $sql_penduduk      ="SELECT * FROM `penduduk` where jabatan='penduduk'";
    $eks_peduduk       =mysqli_query($konek,$sql_penduduk);
    $jml_penduduk      =mysqli_num_rows($eks_peduduk);  

    $sql_admin         ="SELECT * FROM `penduduk` where jabatan='admin'";
    $eks_admin         =mysqli_query($konek,$sql_admin);
    $jml_admin         =mysqli_num_rows($eks_admin);  

    $sql_jml_suhu       = "SELECT * FROM `perjalanan` where suhu_tubuh > 37 and tanggal='$tanggal'";
    $eksekusi_jml_suhu  = mysqli_query($konek,$sql_jml_suhu);
    $jml_suhu           = mysqli_num_rows($eksekusi_jml_suhu);

    $sql_jml_lok       = "SELECT * FROM `perjalanan` where nik='$nik' and tanggal='$tanggal'";
    $eksekusi_sql_lok  = mysqli_query($konek,$sql_jml_lok);
    $jml_lok           = mysqli_num_rows($eksekusi_sql_lok);

    $sql_suhu          = "SELECT * FROM `perjalanan` where nik='$nik' ORDER BY id_perjalanan desc";
    $eksekusi_sql_suhu = mysqli_query($konek,$sql_suhu);
    $data_suhu         = mysqli_fetch_array($eksekusi_sql_suhu);
    $suhu_terahir      = $data_suhu['suhu_tubuh'];
    if(empty($suhu_terahir))
    {
      $suhu_terahir = 0;
    }

    $lokasi_terakhir = $data_suhu['lokasi'];
    if(empty($lokasi_terakhir))
    {
      $lokasi_terakhir = "Perjalanan Kosong";
    }

?>
<style type="text/css">
  .info-panel{
        margin-top: -100px;
  }
</style>
<div class="p-5 mb-4 text-center bg-dark text-white" style="
    background-image: url('img/gambar3.png');
    background-size: cover;
    height: 400px;">
      <div class="container-fluid py-5">
        <h1 class="display-5 text-shadow">Selamat Datang <span class="text-primary fw-bold"><?php echo ucwords($nama_lengkap) ;?></span></h1>
        <p class="fs-4">Anda Masuk Menggunakan Akun Admin</p>
        <p class="mb-5 text-center fw-bold">Hari ini : 
          <?php 
            echo hari_indo($hari);
            echo ", ";
            echo tgl_indo($tanggal);
          ?>
        </p>
      </div>
    </div>

      <div class="container p-3">
        <div class="row info-panel">
          <div class="col-sm-4">
            <div class="card h-100 text-primary shadow ">
              <div class="card-body" >
                <div class="card-body-icon">
                <i class="fa-solid fa-map-location-dot me-2"></i>
                </div>
                <h5 class="card-title text-center">Lokasi Terakhir Dikunjungi Hari Ini</h5>
                <div class="display-6 fw-bold"><?php echo $lokasi_terakhir;?></div>
              </div>
              <div class="card-footer">
                  <a class="text-primary fw-bold" href="history.php"><p class="card-text">Selengkapnya</p></a>
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="card h-100 text-danger shadow">
              <div class="card-body">
                <div class="card-body-icon">
                <i class="fa-solid fa-temperature-high me-2"></i>
                </div>
                <h5 class="card-title text-center">Suhu Tertinggi</h5>
                <div class="display-4 fw-bold"><?php echo $suhu_terahir;?>°C</div>
              </div>
              <div class="card-footer">
                  <a class="text-danger fw-bold" href="history.php"><p class="card-text">Selengkapnya</p></a>
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="card h-100 text-warning shadow">
              <div class="card-body">
                <div class="card-body-icon">
                <i class="fa-solid fa-location-dot me-2"></i>
                </div>
                <h5 class="card-title text-center">Jumlah Perjalanan Hari ini</h5>
                <div class="display-4 fw-bold"><?php echo $jml_lok;?></div>
              </div>
              <div class="card-footer">
                  <a class="text-warning fw-bold" href="perjalanan.php"><p class="card-text">Selengkapnya</p></a>
              </div>
            </div>
          </div>
        </div>

        <?php
        if($jabatan=='admin'){
        ?>
        <div class="row mt-3">
          <div class="col-sm-4">
            <div class="card h-100 text-success shadow">
              <div class="card-body ">
                <div class="card-body-icon">
                <i class="fa-solid fa-user me-2"></i>
                </div>
                <h5 class="card-title text-center">Jumlah Seluruh Penduduk</h5>
                <div class="display-4 fw-bold"><?php echo $jml_penduduk;?> orang</div>
              </div>
              <br>
              <div class="card-footer">
                  <a class="text-success fw-bold" href="penduduk_man.php"><p class="card-text">Selengkapnya</p></a>
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="card h-100 text-info shadow">
              <div class="card-body">
                <div class="card-body-icon">
                <i class="fa-solid fa-user-gear me-2"></i>
                </div>
                <h5 class="card-title text-center">Jumlah seluruh Admin</h5>
                <div class="display-4 fw-bold"><?php echo $jml_admin;?> orang</div>
              </div>
              <br>
              <div class="card-footer">
                  <a class="text-info fw-bold" href="list_administrator.php"><p class="card-text">Selengkapnya</p></a>
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="card h-100 text-danger shadow">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fa-solid fa-temperature-high me-2"></i>
                </div>
                <h5 class="card-title text-center">Yang Suhunya Tinggi Hari ini</h5>
                <div class="display-4 fw-bold"><?php echo $jml_suhu ; ?> orang</div>
              </div>
              <br>
              <div class="card-footer">
                  <a class="text-danger fw-bold" href="perjalana_penduduk.php"><p class="card-text">Selengkapnya</p></a>
              </div>
            </div>
          </div>
        </div>
        <?php
        }
        ?>
      </div>

      <div class="bg-light mt-5">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
              <p><b>Tentang</b></p>
            <h3 class="text-primary">Vaksinasi COVID-19</h3>
          </div>
          <div class="col-lg-6">
            Pada tahap awal, vaksinasi Covid-19 sudah berhasil diberikan kepada seluruh tenaga kesahatan, asisten tenaga kesehatan, dan mahasiswa yang menjalankan pendidikan profesi kedokteran yang bekerja pada fasilitas pelayanan kesehatan.

            Vaksin tahap kedua juga sudah diberikan kepada lansia, pekerja sektor esensial, dan guru.

            Pemerataan vaksinasi hingga saat ini dilanjutkan untuk masyarakat umum dan terus berjalan hingga berhasil menjangkau seluruh warga negara Indonesia dan warga negara asing yang bertempat tinggal di Indonesia.

            Harapannya dengan upaya pemerataan vaksinasi ini, Indonesia dapat segera bangkit dan terbebas dari penyebaran virus Covid-19.
          </div>
          
        </div>
      </div>
      <hr>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
            <p><b>Tentang</b></p>
          <h3 class="text-primary">Apa itu PeduliDiri?</h3>
        </div>
        <div class="col-lg-6">
          PeduliDiri adalah aplikasi yang dikembangkan untuk membantu instansi pemerintah terkait dalam melakukan pelacakan untuk menghentikan penyebaran Coronavirus Disease (COVID-19).

          Aplikasi ini mengandalkan partisipasi masyarakat untuk saling membagikan data lokasinya saat bepergian agar penelusuran riwayat kontak dengan penderita COVID-19 dapat dilakukan.

          Pengguna aplikasi ini juga akan mendapatkan notifikasi jika berada di keramaian atau berada di zona merah, yaitu area atau kelurahan yang sudah terdata bahwa ada orang yang terinfeksi COVID-19 positif atau ada Pasien Dalam Pengawasan.
              
      </div>
    </div>
    </div>
    <!-- <div class="container border mt-2 bg-light p-3 konten">
        <h5 class="text-primary"><i class="fa-solid fa-house-user me-2"></i>Beranda</h5>
        <hr>
        <div class="border p-3 bg-light text-dark rounded-3">
            <p class="text-center display-1"><i class="fa-solid fa-briefcase-medical me-2 text-danger"></i></p>
            <p class=" text-center">Selamat Datang <span class="fw-bold"><?php echo $nama_lengkap;?></span></p>
            <p class="text-center">Anda masuk menggunakan akun <?php echo $jabatan;?></p>
            <p class="mb-5 text-center fw-bold">Hari ini, 
              <?php 
                echo hari_indo($hari);
                echo ", ";
                echo tgl_indo($tanggal);
              ?>
            </p>
        </div>
        <div class="row p-3">
            <div class="card me-3 bg-info" style="width: 18rem;"> -->
                <!-- buang image nya -->
                <!-- <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                  <h5 class="card-title">LOKASI KUNJUNG HARI INI</h5>
                  <div class="display-4 fw-bold"><?php echo $jml_lok;?></div> -->
                  <!-- <a href=""><p class="card-text">Selengkapnya</p></a> -->
                <!-- </div>
            </div>

            <div class="card me-3 bg-success" style="width: 18rem;"> -->
                <!-- buang image nya -->
                <!-- <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fa-solid fa-thermometer"></i>
                    </div>
                  <h5 class="card-title">SUHU TUBUH TERAKHIR</h5>
                  <div class="display-4 fw-bold"><?php echo $suhu_terahir;?></div> -->
                  <!-- <a href=""><p class="card-text">Selengkapnya</p></a> -->
                <!-- </div>
            </div>

            <div class="card me-3 bg-warning" style="width: 18rem;"> -->
                <!-- buang image nya -->
                <!-- <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fa-solid fa-map-location"></i>
                    </div>
                  <h5 class="card-title">LOKASI TERAKHIR</h5>
                  <div class="display-6 fw-bold"><?php echo $lokasi_terakhir;?></div> -->
                  <!-- <a href=""><p class="card-text">Selengkapnya</p></a> -->
                <!-- </div>
            </div>
        </div>
    </div> -->
<?php
include "bawah.php";

?>