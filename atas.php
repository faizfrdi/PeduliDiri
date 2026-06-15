
    <?php $nama_lengkap = $_SESSION['nama_lengkap_sess'];?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/fa.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/datatable.b5.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/responsive.b5.min.css">
    <link rel="icon" href="img/shield-virus.png">
    <title>PeduliDiri</title>
  </head>
<body>
<nav class="navbar navbar-expand-lg navbar-primary bg-light sticky-top shadow">
    <div class="container">
        <span class="navbar-brand mb-0 h1 text-primary"><i class="fa-solid fa-shield-virus me-2"></i>Peduli Diri</span>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="beranda.php"><i class="fa-solid fa-house-user me-2"></i>Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="perjalanan.php"><i class="fa-solid fa-plane me-2"></i>Perjalanan Hari Ini</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="history.php"><i class="fa-solid fa-clock-rotate-left me-2"></i>Riwayat Perjalanan</a>
          </li>
          <?php
                if($_SESSION['jabatan_sess'] == "admin")
                {
          ?>
          <li class="nav-item dropdown">
            <a class="nav-link active dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-user-gear me-2"></i>Administrator
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="penduduk_man.php"><i class="fa-solid fa-users me-2"></i>Manajemen Penduduk</a></li>
              <li><a class="dropdown-item" href="perjalana_penduduk.php"><i class="fa-solid fa-street-view me-2"></i>Perjalanan Seluruh Penduduk</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="list_administrator.php"><i class="fa-solid fa-user-gear me-2"></i>List Administrator</a></li>
            </ul>
          </li>
          <?php
                }
          ?>
        </ul>
        <div class="d-flex">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <div class="btn-group">
                  <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fa-solid fa-user me-3"></i><?php echo ucwords($nama_lengkap);?>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a class="nav-link active" href="profil.php"><i class="fa-solid fa-address-card me-2"></i>Biodata</a></li>
                    <li><a class="nav-link active" href="logout.php"><i class="fa-solid fa-power-off me-2"></i>Keluar</a></li>
                  </ul>
                </div>
              </li>
            </ul>
        </div>
      </div>
    </div>
  </nav>
</body>