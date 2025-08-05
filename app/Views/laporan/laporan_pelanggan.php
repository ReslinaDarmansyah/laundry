<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Data Pelanggan</title>
  <style>
    body {
      font-family: 'Times New Roman', Times, serif;
      background: #fff;
      padding: 40px;
      color: #000;
      font-size: 14px;
    }

    .laporan-container {
      border: 1px solid #000;
      padding: 25px 30px;
      width: 800px;
      margin: 0 auto;
    }

    .kop {
      text-align: center;
      margin-bottom: 15px;
    }

    .kop h3 {
      margin: 0;
      font-size: 18px;
    }

    .kop p {
      margin: 2px 0;
      font-size: 14px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      font-size: 12.5px;
    }

    table th, table td {
      border: 1px solid #000;
      padding: 4px;
      text-align: center;
    }

    table th {
      font-weight: bold;
    }

    .footer {
      margin-top: 40px;
      width: 250px;
      float: right;
      text-align: center;
      page-break-inside: avoid;
    }

    .clear {
      clear: both;
    }

    .actions {
      margin-top: 60px;
      text-align: center;
    }

    .btn {
      display: inline-block;
      padding: 8px 14px;
      border: 1px solid #000;
      color: #000;
      text-decoration: none;
      font-size: 14px;
      margin: 0 10px;
    }

    .btn i {
      font-size: 20px;
      vertical-align: middle;
      margin-right: 6px;
    }

    /* Perbaikan cetak untuk data panjang */
    table, tr, td, th {
      page-break-inside: avoid !important;
    }

    thead {
      display: table-header-group;
    }

    tbody {
      display: table-row-group;
    }

    @media print {
      .actions {
        display: none;
      }

      body {
        -webkit-print-color-adjust: exact;
      }

      .laporan-container {
        width: auto;
        margin: 0;
        padding: 0;
        border: none;
      }
    }
  </style>

  <!-- Bootstrap Icons CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body>
<div class="laporan-container">
  <div class="kop" style="display: flex; align-items: center; justify-content: center; gap: 15px;">
    <img src="<?= base_url('assets/img/logolaundry1.png') ?>" alt="Logo Laundry" style="height: 75px;">
    <div>
      <h3 style="margin-bottom: 3px;">Mr. Jeff Laundry</h3>
      <p style="margin: 0;">Jl. Khatib Sulaiman, Kota Padang</p>
      <h3 style="margin-bottom: 3px;">Laporan Data Pelanggan</h3>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width: 12%;">ID</th>
        <th style="width: 28%;">Nama</th>
        <th style="width: 40%;">Alamat</th>
        <th style="width: 20%;">No HP</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($pelanggan as $p): ?>
      <tr>
        <td><?= $p['id_pelanggan'] ?></td>
        <td><?= $p['nama_pelanggan'] ?></td>
        <td><?= $p['alamat_pelanggan'] ?></td>
        <td><?= $p['hp_pelanggan'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (isset($pager)) : ?>
  <div style="margin-top: 20px;">
    <?= $pager->links('default', 'bootstrap') ?>
  </div>
<?php endif; ?>


  <div class="footer">
    <p>Padang, <?= date('d-m-Y') ?></p>
    <p>Pemilik</p>
    <br><br><br>
    <p>(..................................)</p>
  </div>

  <div class="clear"></div>
</div>

<div class="actions">
<?php
$level = session()->get('level_user');
$linkKembali = '';

if ($level == 'Admin') {
    $linkKembali = base_url('/beranda');
} elseif ($level == 'Pemilik') {
    $linkKembali = base_url('/beranda-pemilik');
} else {
    $linkKembali = base_url('/login');
}
?>

<a href="<?= $linkKembali ?>" class="btn">
  <i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Beranda
</a>

<a href="#" onclick="window.print();" class="btn">
  <i class="bi bi-printer-fill"></i> Cetak
</a>

</div>
</body>
</html>
