<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Harga - Laundry Express</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(to bottom right, #e6f0ff, #fefefe); /* soft blue to white */
    }

    .section-title {
      color: #000066;
      font-weight: bold;
      font-size: 32px;
    }

    .sub-title {
      color: #6c757d;
      font-size: 16px;
      margin-top: -10px;
    }

    .price-card {
      border: none;
      border-radius: 16px;
      background-color: #ffffffd8;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
      transition: 0.3s;
      padding: 25px;
    }

    .price-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .price-card h5 {
      color: #ff6600;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .list-group-item {
      border: none;
      font-size: 15px;
      padding: 8px 0;
      background: transparent;
    }

    .icon-large {
      font-size: 32px;
      color: #000066;
      margin-bottom: 15px;
    }

    .price-tag {
      float: right;
      color: #000;
      font-weight: 600;
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="text-center mb-5">
      <i class="bi bi-tags icon-large"></i>
      <h2 class="section-title">Daftar Harga Layanan Laundry</h2>
    </div>

    <div class="row g-4">

      <!-- Kolom 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="price-card h-100">
          <h5><i class="bi bi-basket-fill me-2"></i>Cuci + Setrika</h5>
          <ul class="list-group mb-3">
            <li class="list-group-item">Reguler 2 Hari <span class="price-tag">6.500/kg</span></li>
            <li class="list-group-item">Reguler 1 Hari <span class="price-tag">8.000/kg</span></li>
            <li class="list-group-item">Express 6 Jam <span class="price-tag">13.000/kg</span></li>
            <li class="list-group-item">Express 2 Jam <span class="price-tag">20.000/kg</span></li>
          </ul>

          <h5><i class="bi bi-folder2-open me-2"></i>Cuci Lipat</h5>
          <ul class="list-group mb-3">
            <li class="list-group-item">Reguler 1 Hari <span class="price-tag">5.000/kg</span></li>
            <li class="list-group-item">Express 6 Jam <span class="price-tag">8.000/kg</span></li>
          </ul>

          <h5><i class="bi bi-clipboard-check me-2"></i>Setrika Saja</h5>
          <ul class="list-group">
            <li class="list-group-item">Reguler 2 Hari <span class="price-tag">4.500/kg</span></li>
            <li class="list-group-item">Reguler 1 Hari <span class="price-tag">5.500/kg</span></li>
            <li class="list-group-item">Express 6 Jam <span class="price-tag">8.000/kg</span></li>
          </ul>
        </div>
      </div>

      <!-- Kolom 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="price-card h-100">
          <h5><i class="bi bi-house-door-fill me-2"></i>Bedding</h5>
          <ul class="list-group">
            <li class="list-group-item">Spray Set Kecil <span class="price-tag">8.000</span></li>
            <li class="list-group-item">Spray Set Sedang <span class="price-tag">12.000</span></li>
            <li class="list-group-item">Spray Set Besar <span class="price-tag">15.000</span></li>
            <li class="list-group-item">Spray Single Kecil <span class="price-tag">6.000</span></li>
            <li class="list-group-item">Spray Single Besar <span class="price-tag">10.000</span></li>
            <li class="list-group-item">Badcover Kecil <span class="price-tag">20.000</span></li>
            <li class="list-group-item">Badcover Sedang <span class="price-tag">30.000</span></li>
            <li class="list-group-item">Badcover Besar <span class="price-tag">45.000</span></li>
            <li class="list-group-item">Selimut Kecil <span class="price-tag">10.000</span></li>
            <li class="list-group-item">Selimut Sedang <span class="price-tag">20.000</span></li>
            <li class="list-group-item">Selimut Besar <span class="price-tag">30.000</span></li>
          </ul>
        </div>
      </div>

      <!-- Kolom 3 -->
      <div class="col-md-12 col-lg-4">
        <div class="price-card h-100">
          <h5><i class="bi bi-stars me-2"></i>Gorden / Tas / Boneka</h5>
          <ul class="list-group">
            <li class="list-group-item">Gorden Tebal <span class="price-tag">8.000/kg</span></li>
            <li class="list-group-item">Gorden Tipis <span class="price-tag">12.000/kg</span></li>
            <li class="list-group-item">Tas Kecil <span class="price-tag">10.000</span></li>
            <li class="list-group-item">Tas Besar <span class="price-tag">20.000</span></li>
            <li class="list-group-item">Boneka Kecil <span class="price-tag">10.000</span></li>
            <li class="list-group-item">Boneka Sedang <span class="price-tag">20.000</span></li>
            <li class="list-group-item">Boneka Besar <span class="price-tag">35.000</span></li>
            <li class="list-group-item">Boneka Jumbo <span class="price-tag">45.000</span></li>
          </ul>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
