<?php
  $session = session();
  $loggedIn = $session->get('logged_in');
  $level    = $session->get('level_user');
  $uri      = service('uri');
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Beranda Pemilik - Mr Jeff Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Quicksand', sans-serif;
      background: linear-gradient(to right, #dbeafe, #ede9fe);
      margin: 0;
    }
    .sidebar {
      width: 260px;
      height: 100vh;
      background: linear-gradient(135deg, #0ea5e9, #0284c7);
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      padding: 20px 15px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }
    .sidebar h5 {
      text-align: center;
      margin-bottom: 20px;
    }
    .sidebar img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 50%;
      display: block;
      margin: 0 auto 10px;
    }
    .sidebar a {
      display: block;
      color: #e0f2fe;
      padding: 10px 15px;
      text-decoration: none;
      margin-bottom: 5px;
      border-radius: 6px;
      transition: background 0.3s;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background: rgba(255,255,255,0.15);
      color: #fff;
    }

    .content {
      margin-left: 260px;
      padding: 30px;
    }

    .card-welcome {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    .foto-usaha {
      width: 100%;
      height: 350px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <img src="https://img.freepik.com/free-vector/laundry-cleaning-illustration-with-washing-machine_24908-59523.jpg" alt="Logo Laundry">
    <h5>Mr Jeff Laundry</h5>

    <!-- Judul Menu -->
    <a href="#" class="active">
      <i class="bi bi-folder me-2"></i> Laporan
    </a>

    <!-- Link dinamis -->
    <a href="<?= base_url('pelanggan/laporan') ?>" class="<?= ($uri->getSegment(1) == 'pelanggan') ? 'active' : '' ?>">
      <i class="bi bi-file-earmark-text me-2"></i> Laporan Pelanggan
    </a>
    <a href="<?= base_url('laporan/user') ?>" class="<?= ($uri->getSegment(2) == 'user') ? 'active' : '' ?>">
      <i class="bi bi-people me-2"></i> Laporan User
    </a>
    <a href="<?= base_url('laporan/jenis_laundry') ?>" class="<?= ($uri->getSegment(2) == 'jenis_laundry') ? 'active' : '' ?>">
      <i class="bi bi-tags me-2"></i> Laporan Jenis Cucian
    </a>
    <a href="<?= base_url('laporan/tampilan_laporan') ?>" class="<?= ($uri->getSegment(2) == 'tampilan_laporan') ? 'active' : '' ?>">
      <i class="bi bi-cash-coin me-2"></i> Laporan Pengeluaran
    </a>
    <a href="<?= base_url('laporan/tampilan_laporan_pencucian') ?>" class="<?= ($uri->getSegment(2) == 'tampilan_laporan_pencucian') ? 'active' : '' ?>">
      <i class="bi bi-cash-coin me-2"></i> Laporan Pencucian Masuk
    </a>

    <hr class="bg-light" />
    <a href="<?= base_url('logout') ?>">
      <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>
  </div>

  <!-- Konten -->
  <div class="content">
    <div class="card-welcome">
      <h3>Selamat Datang, Pemilik!</h3>
      <p>Gunakan menu di sebelah kiri untuk melihat laporan operasional laundry Anda.</p>
    </div>

    <img src="https://www.grandwisata.net/wp-content/uploads/2022/11/laundry-terdekat.jpg" alt="Foto Usaha" class="foto-usaha">
  </div>

</body>
</html>
