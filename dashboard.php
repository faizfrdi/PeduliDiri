<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/fa.css" rel="stylesheet">
    
    <link rel="icon" href="img/shield-virus.png">
    <style type="text/css">
      .card-body-icon{
          position: absolute;
          z-index: 0;
          top: 25px;
          right: 3px;
          opacity: 0.4;
          font-size: 80px;
        }
      .login{
        margin-top: -50px;
      }
      .text-shadow{
        text-shadow: 1px 1px 1px rgba(0, 0, 0, 1.0) ;
      }
    </style>
   

    <title>Peduli Diri</title>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light  sticky-top ">
      <div class="container">
        <span class="navbar-brand text-primary mb-0 h1"><i class="fa-solid fa-shield-virus me-2"></i>Peduli Diri</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          </ul>
          <ul class="navbar-nav">
            <li>
              <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
              Daftar Akun Baru<i class="fa-solid fa-user-plus me-2"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    
    <div class="p-5 mb-4 bg-image" style="
    background-image: url('img/gambar1.png');
    background-size: cover;
    height: 400px;
    ">
      <div class="container py-5">
        <h1 class="display-5 fw-bold text-white"><span class="text-shadow">Selamat Datang</span></h1>
        <p class="col-md-8 fs-4">Lindungi diri dan sekitar dengan sering menggunakan Peduli Diri</p>
        <button type="button" class="btn btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#exampleModal">
          Daftar Akun Baru<i class="fa-solid fa-arrow-right ms-2"></i>
        </button>
      </div>
    </div>

    <div class="container border p-4 rounded-3 shadow mb-5 login bg-white">
      <h3 class="text-primary fw-bold">Formulir Masuk</h3><hr>
        <form class="row g-3 needs-validation" novalidate action="login_cek.php" method="POST">
          <div class="col-md-4">
            <label for="validationCustom01" class="form-label">Nomor Induk Kewarganegaraan</label>
            <input type="text" class="form-control" id="validationCustom01" name="nik" required>
            <div class="invalid-feedback">
              Isi Sesuai Dengan Nomor Induk Kewarganegaraan Anda
            </div>
          </div>
          <div class="col-md-4">
            <label for="validationCustom02" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" id="validationCustom02" name="tgl_lahir" required>
            <div class="invalid-feedback">
              Isi Sesuai Dengan Tanggal Lahir Anda
            </div>
          </div>
          <div class="col-md-4">
            <label class="form-label"><span class="text-white">......</span></label>
            <button class="btn btn-primary form-control" type="submit"><i class="fa-solid fa-right-to-bracket me-2"></i>Masuk</button>
          </div>
        </form>
    </div>


    <div class="bg-light">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
              <p><b>Tentang</b></p>
            <h3>Vaksinasi COVID-19</h3>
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
          <h3>Apa itu PeduliDiri?</h3>
        </div>
        <div class="col-lg-6">
          PeduliDiri adalah aplikasi yang dikembangkan untuk membantu instansi pemerintah terkait dalam melakukan pelacakan untuk menghentikan penyebaran Coronavirus Disease (COVID-19).

          Aplikasi ini mengandalkan partisipasi masyarakat untuk saling membagikan data lokasinya saat bepergian agar penelusuran riwayat kontak dengan penderita COVID-19 dapat dilakukan.

          Pengguna aplikasi ini juga akan mendapatkan notifikasi jika berada di keramaian atau berada di zona merah, yaitu area atau kelurahan yang sudah terdata bahwa ada orang yang terinfeksi COVID-19 positif atau ada Pasien Dalam Pengawasan.
              
      </div>
    </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-primary" id="exampleModalLabel"><i class="fa-solid fa-user-plus me-2"></i>Formulir Daftar Akun Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form class="row g-3 needs-validation" novalidate action="penduduk_daftar.php" method="POST">
                <div class="mb-3">
                    <label class="form-label" for="validationCustom01"><i class="fa-solid fa-id-card me-2"></i>Nomor Induk Kewarganegaraan</label>
                    <input type="text" name="nik" class="form-control" id="validationCustom01" required>
                    <div class="invalid-feedback">
                    Isi Sesuai Dengan Nomor Induk Kewarganegaraan Anda
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom02"><i class="fa-solid fa-signature me-2"></i>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" id="validationCustom02" required>
                    <div class="invalid-feedback">
                    Isi Sesuai Dengan Nama Lengkap Anda
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom03"><i class="fa-solid fa-calendar me-2"></i>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control" id="validationCustom03" required>
                    <div class="invalid-feedback">
                    Isi Sesuai Dengan Tanggal Lahir Anda
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom04"><i class="fa-solid fa-at me-2"></i>Email</label>
                    <input type="email" class="form-control" name="email" id="validationCustom04" required>
                    <div class="invalid-feedback">
                    Isi Sesuai Dengan Email Anda
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="validationCustom05"><i class="fa-solid fa-phone me-2"></i>Nomor Telepon</label>
                    <input type="text" name="no_telp" class="form-control" id="validationCustom05" required>
                    <div class="invalid-feedback">
                    Isi Sesuai Dengan Nomor Telepon Anda
                    </div>
                </div>
              <button type="submit" class="btn btn-success mb-4 me-2 form-control">
              <i class="fa-solid fa-user-plus me-2"></i>Daftar
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="border bg-secondary sticky-bottom pt-3 mt-5">
      <p class="text-center "><span class="text-light">Copyright 2022</span></p>
      &nbsp;
    </div>





    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery.js"></script>
    <script src="js/jquery.dt.min.js"></script>
    <script src="js/datatable.min.js"></script>
    <script src="js/fa.js"></script>
    <script src="js/datatable.js"></script>
    <script type="text/javascript">
      // Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  var forms = document.querySelectorAll('.needs-validation')

  // Loop over them and prevent submission
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }

        form.classList.add('was-validated')
      }, false)
    })
})()
    </script>
  </body>
</html>