<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Nota Pencucian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px 20px;
    }
    
    .nota-container {
      background: #fff0f6;
      padding: 30px 40px;
      border: 1px solid #f8bbd0;
      border-radius: 12px;
      max-width: 750px;
      margin: 0 auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .nota-header {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-bottom: 10px;
    }
    .nota-header .logo {
      max-height: 50px;
    }
    .nota-header .header-title {
      text-align: center;
    }
    .nota-header h4 {
      margin: 0;
      color: #d81b60;
    }
    .nota-header p {
      font-size: 14px;
      margin: 0;
    }
    .underline {
      border-bottom: 2px solid #d81b60;
      margin: 10px 0 20px;
    }
    .nota-info {
      font-size: 14px;
      margin-bottom: 20px;
    }
    .nota-info td {
      padding: 3px 6px;
      vertical-align: top;
    }
    .nota-info td:first-child {
      width: 150px;
      white-space: nowrap;
    }
    .nota-info td:nth-child(2) {
      width: 10px;
      text-align: center;
    }
    .nota-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
      background-color: #fff;
    }
    .nota-table th, .nota-table td {
      border: 1px solid #f8bbd0;
      padding: 8px;
      text-align: center;
      font-size: 14px;
    }
    .nota-table th {
      background-color: #ffeaf2;
    }
    .signature {
      margin-top: 40px;
      font-size: 14px;
      text-align: right;
    }
    .signature .ttd {
      margin-top: 60px;
    }
    .print-btn {
      margin-bottom: 15px;
      text-align: right;
    }
  </style>
</head>
<body>



<div class="container">

  <?php if (!empty($nota)) : ?>
    <div class="print-btn">
      <button onclick="window.print()" class="btn btn-outline-danger btn-sm">
        🖸️ Cetak Halaman
      </button>
    </div>

    <div class="nota-container">
      <div class="nota-header">
      <img src="<?= base_url('assets/img/logolaundry1.png') ?>" alt="Logo Laundry" class="logo" style="max-height: 130px; width: auto;">
        <div class="header-title">
          <h4>Mr. Jeff Laundry</h4>
          <p>Jl. Khatib Sulaiman, Kota Padang, Sumatera Barat</p>
          <h5 class="text-secondary">Nota Pencucian</h5>
        </div>
      </div>
      <div class="underline"></div>

      <table class="nota-info">
        <tr>
          <td>No Nota</td>
          <td>:</td>
          <td><?= esc($nota['id_pencucian']) ?></td>
        </tr>
        <tr>
          <td>Tanggal Masuk</td>
          <td>:</td>
          <td><?= date('d-m-Y', strtotime($nota['tgl_masuk'])) ?></td>
        </tr>
        <tr>
          <td>Tanggal Diambil</td>
          <td>:</td>
          <td><?= ($nota['tgl_diambil'] && $nota['tgl_diambil'] !== '0000-00-00') ? date('d-m-Y', strtotime($nota['tgl_diambil'])) : '-' ?></td>
        </tr>
        <tr>
          <td>Nama Pelanggan</td>
          <td>:</td>
          <td><?= esc($nota['nama_pelanggan']) ?></td>
        </tr>
      </table>

      <table class="nota-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Jenis Cucian</th>
            <th>Berat (Kg)</th>
            <th>Harga / Kg</th>
            <th>Status</th>
            <th>Total Harga</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td><?= esc($nota['jenis']) ?></td>
            <td><?= esc($nota['berat_cucian']) ?></td>
            <td>Rp <?= number_format($nota['harga'], 0, ',', '.') ?></td>
            <td><?= esc($nota['status_cucian']) ?></td>
            <td>Rp <?= number_format($nota['total_harga'], 0, ',', '.') ?></td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="5" class="text-end"><strong>Grand Total</strong></td>
            <td><strong>Rp <?= number_format($nota['total_harga'], 0, ',', '.') ?></strong></td>
          </tr>
        </tfoot>
      </table>

      <div class="signature">
        <p><strong>Padang, <?= date('d-m-Y') ?></strong></p>
        <p class="ttd">( _______________________ )</p>
      </div>
    </div>
    <div class="text-center mt-3">
  <a href="<?= base_url('pencucian') ?>" class="btn btn-secondary btn-sm">
    ⬅️ Kembali
  </a>
</div>


  <?php else : ?>
    <div class="alert alert-danger">
      Nota tidak ditemukan.
    </div>
  <?php endif; ?>

</div>

</body>
</html>
