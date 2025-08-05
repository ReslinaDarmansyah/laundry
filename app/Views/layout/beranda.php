<?php
  $session = session();
  $loggedIn = $session->get('logged_in');
  $level    = $session->get('level_user');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
<link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
<style>
  body {
    font-family: 'Quicksand', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #dbeafe, #ede9fe); 
    background-image: url('https://www.transparenttextures.com/patterns/white-diamond.png');
    background-size: cover;
    background-attachment: fixed;
  }
  


  .sidebar {
  width: 260px;
  min-height: 100vh;
  background: linear-gradient(135deg, #0ea5e9, #0284c7); 
  color: #fff; 
  position: fixed;
  top: 0;
  left: 0;
  padding-top: 20px;
  transition: all 0.3s ease;
  z-index: 1000;
  overflow-y: auto;
  backdrop-filter: blur(8px);
  box-shadow: 2px 0 12px rgba(0, 0, 0, 0.1);
  border-right: 1px solid rgba(255, 255, 255, 0.1);
}




  .sidebar a {
    color: #e0e0e0;
    display: block;
    padding: 9px 20px;
    text-decoration: none;
    font-size: 15px;
    transition: all 0.3s ease;
  }

  .sidebar a:hover, .sidebar a.active {
    background-color: rgba(255, 255, 255, 0.1);
    color: #fff;
    border-left: 4px solid #fff;
  }

  .sidebar a.disabled {
    pointer-events: none;
    opacity: 0.5;
  }

  .sidebar-header {
    text-align: center;
    margin-bottom: 10px;
  }

  .sidebar-header img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
    box-shadow: 0 0 10px rgba(255,255,255,0.2);
  }

  .sidebar-header h5 {
    margin: 0;
    font-size: 20px;
    font-weight: bold;
  }

  .submenu a {
    font-size: 14px;
    padding-left: 36px;
    color: #cfe2ff;
  }

  .submenu a:hover {
    color: #ffffff;
  }

  .content {
    margin-left: 260px;
    padding: 40px 30px;
  }

  .header-section {
    border-bottom: 3px solid #0d6efd;
    padding-bottom: 10px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .header-section i {
    font-size: 28px;
    color: #0d6efd;
  }

  .profile-card {
    background: rgba(255, 255, 255, 0.7);
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
    transition: 0.3s;
  }

  .profile-card:hover {
    transform: scale(1.01);
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
  }

  .carousel-item img {
    height: 420px;
    object-fit: cover;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
  }

  .galeri-img {
    cursor: zoom-in;
    height: 280px;
    object-fit: cover;
    width: 100%;
    transition: 0.3s;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
  }

  .galeri-img:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
  }
</style>

</head>
<body>
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <img src="https://img.freepik.com/free-vector/laundry-cleaning-illustration-with-washing-machine_24908-59523.jpg" alt="Logo">
      <h5>Mr Jeff Laundry</h5>
    </div>

    <a href="<?= base_url('beranda') ?>" class="<?= service('uri')->getSegment(1) == 'beranda' ? 'active' : '' ?> <?= (!$loggedIn || $level != 'Admin') ? 'disabled' : '' ?>">
      <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="#" class="<?= (!$loggedIn || $level != 'Admin') ? 'disabled' : '' ?>">
      <i class="bi bi-folder me-2"></i> Data Master
    </a>
    <div class="submenu">
      <a href="<?= base_url('pelanggan') ?>" class="<?= (!$loggedIn || $level != 'Admin') ? 'disabled' : '' ?>">
        <i class="bi bi-person-lines-fill me-2"></i> Pelanggan
      </a>
      <a href="<?= base_url('user') ?>" class="<?= (!$loggedIn || $level != 'Admin') ? 'disabled' : '' ?>">
        <i class="bi bi-people me-2"></i> User
      </a>
      <a href="<?= base_url('jenis-laundry') ?>" class="<?= (!$loggedIn || $level != 'Admin') ? 'disabled' : '' ?>">
        <i class="bi bi-tags me-2"></i> Jenis Laundry
      </a>
      <a href="<?= base_url('pengeluaran') ?>" class="<?= (!$loggedIn || $level != 'Admin') ? 'disabled' : '' ?>">
        <i class="bi bi-cash-coin me-2"></i> Data Pengeluaran
      </a>
    </div>

    <a href="<?= base_url('pencucian') ?>" class="<?= (!$loggedIn || $level != 'Admin') ? 'disabled' : '' ?>">
      <i class="bi bi-cart-check me-2"></i> Transaksi
    </a>


    <a href="#" class="<?= (!$loggedIn || !in_array($level, ['Admin'])) ? 'disabled' : '' ?>">
      <i class="bi bi-folder me-2"></i> Laporan
    </a>
    <div class="submenu">
  <a class="nav-link" href="<?= base_url('pelanggan/laporan') ?>">
    <i class="bi bi-file-earmark-text"></i> Laporan Pelanggan
  </a>
  
</li>

<a href="<?= base_url('laporan/user') ?>" class="<?= (!$loggedIn || !in_array($level, ['Admin'])) ? 'disabled text-muted' : '' ?>">

    <i class="bi bi-people me-2"></i> Laporan User
</a>

<a href="<?= base_url('laporan/jenis_laundry') ?>" class="<?= (!$loggedIn || !in_array($level, ['Admin'])) ? 'disabled text-muted' : '' ?>">
    <i class="bi bi-tags me-2"></i> Laporan Jenis Cucian
</a>

<a href="<?= base_url('laporan/tampilan_laporan') ?>" class="<?= (!$loggedIn || !in_array($level, ['Admin'])) ? 'disabled text-muted' : '' ?>">
    <i class="bi bi-cash-coin me-2"></i> Laporan Pengeluaran 
</a>

<a href="<?= base_url('laporan/tampilan_laporan_pencucian') ?>" class="<?= (!$loggedIn || !in_array($level, ['Admin'])) ? 'disabled text-muted' : '' ?>">
    <i class="bi bi-cash-coin me-2"></i> Laporan Pencucian Masuk
</a>
    </div>

    <?php if ($loggedIn): ?>
      <a href="<?= base_url('logout') ?>">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
      </a>
    <?php endif; ?>
  </div>

  <div class="content">
    <div class="header-section">
      <div class="d-flex align-items-center gap-3">
        <i class="bi bi-shop-window"></i>
        <h3 class="m-0">Profil Laundry</h3>
      </div>
      <?php if (!$loggedIn): ?>
        <a href="<?= base_url('login') ?>" class="btn btn-outline-primary">
          <i class="bi bi-person-circle"></i>
        </a>
      <?php endif; ?>
    </div>

    <div id="profileCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://i.pinimg.com/736x/ac/24/68/ac2468c818209380f5635e22b9940cdb.jpg" class="d-block w-100" alt="Foto Usaha Laundry">
        </div>
        <div class="carousel-item">
          <img src="https://www.grandwisata.net/wp-content/uploads/2022/11/laundry-terdekat.jpg" class="d-block w-100" alt="Interior Laundry">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#profileCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#profileCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <div class="profile-card p-4 rounded shadow-sm border text-white" style="background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);"
>
  <div class="d-flex align-items-center mb-3">
    <i class="bi bi-droplet-half fs-3 text-white me-2"></i>
    <h4 class="m-0">Tentang <strong>Mr. Jeff Laundry</strong></h4>
  </div>

  <ul class="list-unstyled mb-3">
    <li class="mb-2">
      <i class="bi bi-geo-alt-fill text-white me-2"></i>
      <strong>Alamat:</strong> Jl. Khatib Sulaiman No 49 A, Padang
    </li>
    <li class="mb-2">
      <i class="bi bi-telephone-fill text-white me-2"></i>
      <strong>Telepon:</strong> +62 822 8766 4006
    </li>
  </ul>

  <p>
    <i class="bi bi-check2-circle text-white me-1"></i>
    Kami menghadirkan layanan <strong>cepat</strong>, <strong>bersih</strong>, dan <strong>profesional</strong>.
  </p>
  <p>
    Melayani individu & keluarga — kami hadir untuk <strong>kemudahan Anda</strong>.
  </p>
</div>


    <div class="mt-5">
      <h4 class="mb-4">Galeri Usaha</h4>
      <div class="row g-3">
        <div class="col-md-4">
          <img src="https://vinscleanindonesia.com/wp-content/uploads/2023/07/phpy_osog_resized.jpg" class="galeri-img rounded-4" alt="Mesin Cuci Modern">
        </div>
        <div class="col-md-4">
          <img src="https://cuciexpresssurabaya.com/wp-content/uploads/2023/09/usaha-laundry_20170112_110654.jpg" class="galeri-img rounded-4" alt="Layanan Antar Jemput">
        </div>
        <div class="col-md-4">
          <img src="https://www.bondrewash.com/assets/images/de77400a5bce155e6743c3fae076589a.jpg" class="galeri-img rounded-4" alt="Staf Profesional">
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  document.querySelectorAll('.sidebar > a').forEach(function(menu) {
    menu.addEventListener('click', function(e) {
      const nextElem = menu.nextElementSibling;
      if (nextElem && nextElem.classList.contains('submenu')) {
        e.preventDefault();
        nextElem.style.display = (nextElem.style.display === 'block') ? 'none' : 'block';
      }
    });
  });

  document.querySelectorAll('.submenu').forEach(function(submenu) {
    submenu.style.display = 'none';
  });
  
  </script>
</body>
</html>
