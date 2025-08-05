<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mr Jeff Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }
    .topbar {
      background-color: #000066;
      color: white;
      font-size: 14px;
      padding: 5px 0;
    }
    .topbar i {
      margin-right: 5px;
    }
    .navbar-brand img {
      height: 60px;
    }
    .navbar-nav .nav-link {
      color: #ff6600 !important;
      font-weight: 500;
      margin-right: 15px;
    }
    .navbar-nav .nav-link.active {
      border-bottom: 3px solid #000066;
    }
    .hero {
      background-image: url('https://i.pinimg.com/736x/ac/24/68/ac2468c818209380f5635e22b9940cdb.jpg');
      background-size: cover;
      background-position: center;
      position: relative;
      height: 500px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background-color: rgba(255, 123, 0, 0.6);
    }
    .hero-content {
      position: relative;
      color: white;
      text-align: center;
      z-index: 2;
      padding: 0 20px;
    }
    .hero h1 {
      font-size: 48px;
      font-weight: bold;
    }
    .hero p {
      font-size: 18px;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar text-white">
  <marquee behavior="scroll" direction="left" scrollamount="5">
    <i class="bi bi-geo-alt-fill"></i> Jl. Khatib Sulaiman No 49 A, Lolong Belanti, Kec.Padang Utara, Kota Padang, Sumatera Barat 
    <i class="bi bi-whatsapp"></i> 0895602344744
  </marquee>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
    <img src="<?= base_url('assets/img/logolaundry1.png') ?>" alt="Logo Laundry" class="logo" style="max-height: 800px; width: 100px;">
      <div class="ms-2">
      <div style="font-weight: bold; color: #000066; font-style: italic; font-size: 20px;">Mr Jeff Laundry Padang</div>
        <small style="font-size: 14px; color: #6c757d;">Cucian Anda Selesai Dalam 2 Jam</small>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
        <a class="nav-link " href="<?= base_url() ?>">Beranda</a>
        </li>
        <li class="nav-item">
        <a class="nav-link " href="<?= base_url('tentang') ?>">Tentang Kami</a>
        </li>
        <li class="nav-item">
        <a class="nav-link " href="<?= base_url('daftar-harga') ?>">Daftar Harga</a>
        </li>
        <li class="nav-item">
        <a class="nav-link " href="<?= base_url('cek-status') ?>">Cek Status Cucian</a>
        </li>
        <li class="nav-item">
        <a href="<?= base_url('login') ?>" class="btn btn-warning ms-3 d-flex align-items-center px-3 py-2 rounded-pill shadow-sm" style="font-weight: 600;">
  <i class="bi bi-person-fill me-2"></i> Login
</a>
</li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
  <div class="hero-content">
    <h1>Laundry Express </h1>
    <p>Laundry Express Tersedia Paket Kilat 2 Jam, 6 Jam</p>
  </div>
</section>

<!-- MENGAPA MEMILIH KAMI -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="mb-4 fw-bold" style="color: #000066;">Mengapa Memilih Kami?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 shadow border-0">
          <div class="card-body">
            <i class="bi bi-stopwatch display-4 text-warning mb-3"></i>
            <h5 class="card-title fw-bold">Layanan Kilat</h5>
            <p class="card-text">Kami menyediakan layanan kilat 2 jam, 6 jam untuk Anda yang butuh cepat.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow border-0">
          <div class="card-body">
            <i class="bi bi-shield-check display-4 text-warning mb-3"></i>
            <h5 class="card-title fw-bold">Bersih & Higienis</h5>
            <p class="card-text">Kebersihan adalah prioritas kami. Cucian dijamin bersih dan higienis sampai ke tangan Anda.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow border-0">
          <div class="card-body">
            <i class="bi bi-truck display-4 text-warning mb-3"></i>
            <h5 class="card-title fw-bold">Pelayanan Ramah</h5>
            <p class="card-text">Kami selalu mengutamakan pelayanan yang ramah dan profesional demi kenyamanan pelanggan.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- GALERI FOTO -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-4" style="color: #000066;">Galeri Suasana Laundry</h2>
    <div class="row g-4">
      <div class="col-md-4">
      <img src="<?= base_url('assets/img/gambar1.png') ?>" class="img-fluid rounded shadow-sm" alt="Galeri 1">
      </div>
      <div class="col-md-4">
      <img src="<?= base_url('assets/img/gambar2.png') ?>" class="img-fluid rounded shadow-sm" alt="Galeri 1">
      </div>
      <div class="col-md-4">
      <img src="<?= base_url('assets/img/gambar3.png') ?>" class="img-fluid rounded shadow-sm" alt="Galeri 1">
      </div>
    </div>
  </div>
  <!-- JAM OPERASIONAL -->
<!-- JAM OPERASIONAL (GAYA SEPERTI LAUNDRYEXPRESSHOKOS) -->
<!-- CARA KERJA -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-4" style="color: #000066;">Bagaimana Proses Kami?</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card border-0 h-100 shadow-sm">
          <div class="card-body">
            <i class="bi bi-box-arrow-in-down display-4 text-warning mb-3"></i>
            <h6 class="fw-bold">1. Terima Cucian</h6>
            <p class="mb-0">Kami catat dan timbang pakaian Anda dengan detail & transparan.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-0 h-100 shadow-sm">
          <div class="card-body">
            <i class="bi bi-droplet-half display-4 text-warning mb-3"></i>
            <h6 class="fw-bold">2. Proses Cuci</h6>
            <p class="mb-0">Pencucian dengan mesin modern dan deterjen berkualitas.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-0 h-100 shadow-sm">
          <div class="card-body">
            <i class="bi bi-wind display-4 text-warning mb-3"></i>
            <h6 class="fw-bold">3. Pengeringan & Setrika</h6>
            <p class="mb-0">Pakaian dikeringkan dan disetrika rapi oleh staf berpengalaman.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-0 h-100 shadow-sm">
          <div class="card-body">
            <i class="bi bi-check-circle-fill display-4 text-warning mb-3"></i>
            <h6 class="fw-bold">4. Siap Diambil</h6>
            <p class="mb-0">Cucian siap diambil sesuai waktu layanan yang dipilih.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</section>
</section>
</section>
<footer style="background-color: #000066; padding: 20px 0;">
  <div class="container text-center">
    <small class="text-white">&copy; <?= date('Y') ?> Mr Jeff Laundry. All rights reserved.</small>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
