<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mr Jeff Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #eaf6ff;
      font-family: 'Segoe UI', sans-serif;
    }
    .card-laundry {
      border-radius: 18px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      background: #ffffff;
      padding: 40px;
      max-width: 650px;
      margin: auto;
      text-align: center;
    }
    .laundry-img {
      width: 160px;
      margin-bottom: 25px;
    }
    .btn-custom {
      border-radius: 30px;
      padding: 10px 24px;
      font-size: 15px;
      border: none;
      font-weight: bold;
    }
    h1 {
      font-size: 1.8rem;
      font-style: italic;
      font-weight: 400;
      letter-spacing: 1px;
      color: #333;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.08);
    }
    p {
      font-size: 15px;
      color: #555;
      font-style: italic;
    }
    .btn-status {
      background-color: #198754;
      color: white;
    }
    .btn-status:hover {
      background-color: #157347;
    }
    .table-section {
      max-width: 900px;
      margin: 50px auto 20px;
      background: #ffffff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .table-section h4 {
      margin-bottom: 25px;
      color: #003366;
      font-weight: 600;
    }
    table th {
      background-color: #cce0ff;
      color: #003366;
    }
  </style>
</head>
<body>

  <div class="d-flex align-items-center justify-content-center vh-100">
    <div class="card-laundry">
      <img src="https://png.pngtree.com/png-clipart/20220302/original/pngtree-drying-clothes-png-image_7361593.png" alt="Jemuran Baju" class="laundry-img">
      <h1 class="mb-3">Selamat Datang di Mr Jeff Laundry</h1>
      <p class="mb-4">Solusi cepat dan bersih untuk semua kebutuhan laundry Anda.</p>
      <div class="d-flex justify-content-center gap-3">
        <a href="<?= base_url('cekstatus') ?>" class="btn btn-status btn-custom">Cek Status Cucian</a>
      </div>
    </div>
  </div>

  <?php if (isset($order_terbaru) && !empty($order_terbaru)) : ?>
  <div class="table-section">
    <h4>Order Terbaru</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tanggal Masuk</th>
            <th>Pelanggan</th>
            <th>Jenis</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($order_terbaru as $o): ?>
          <tr>
            <td><?= $o['id_pencucian'] ?></td>
            <td><?= $o['tgl_masuk'] ?></td>
            <td><?= $o['nama_pelanggan'] ?></td>
            <td><?= $o['jenis'] ?></td>
            <td>Rp <?= number_format($o['total_harga'], 0, ',', '.') ?></td>
            <td><?= $o['status_cucian'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

</body>
</html>
