<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami - Laundry Express Hokos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }
    .hero-header {
      background: linear-gradient(to right, #000066, #003366);
      color: white;
      padding: 5px 0 30px;
      text-align: center;
    }
    .hero-header h1 {
      font-size: 48px;
      font-weight: bold;
    }
    .content-section {
      padding: 60px 0;
    }
    .content-section h2 {
      color: #000066;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .feature-list li {
      margin-bottom: 10px;
      font-size: 16px;
    }
    .feature-list i {
      color: #28a745;
    }
    footer {
      background-color: #000066;
      color: white;
      padding: 20px 0;
      text-align: center;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<!-- HERO HEADER -->
<section class="hero-header">
  <div class="container">
    <h1>Tentang Kami</h1>
    <p class="lead">Mr Jeff Laundry Padang</p>
  </div>
</section>

<!-- KONTEN UTAMA -->
<section class="content-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="https://png.pngtree.com/thumb_back/fh260/background/20241231/pngtree-animasi-laundry-image_16509877.jpg" class="img-fluid rounded shadow" alt="Tentang Kami">
      </div>
      <div class="col-md-6">
        <h2>Siapa Kami?</h2>
        <p class="text-muted">
          Mr Jeff Laundry adalah layanan laundry profesional berbasis teknologi yang berfokus pada kecepatan, kebersihan, dan kepuasan pelanggan. Kami menyediakan layanan berbagai paket kilat (2 jam, 6 Jam) sesuai kebutuhan Anda.
        </p>
        <ul class="list-unstyled feature-list">
        <li><i class="bi bi-check-circle-fill me-2"></i> Layanan Cepat & Tepat Waktu</li>
          <li><i class="bi bi-check-circle-fill me-2"></i> Teknologi Mesin Modern</li>
          <li><i class="bi bi-check-circle-fill me-2"></i> Selesai dalam 3 - 12 Jam</li>
          <li><i class="bi bi-check-circle-fill me-2"></i> Harga Terjangkau, Kualitas Terjaga</li>
          <li><i class="bi bi-check-circle-fill me-2"></i> Staff Profesional & Terlatih</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <small>&copy; <?= date('Y') ?> Mr Jeff Laundry All rights reserved.</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
