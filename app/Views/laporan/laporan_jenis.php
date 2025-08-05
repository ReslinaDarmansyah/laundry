<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Data Jenis Cucian</title>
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

    @media print {
      .actions {
        display: none;
      }
    }
  </style>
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
    <h3 style="margin-bottom: 3px;">Laporan Jenis Cucian</h3>
  </div>
</div>

  <table>
    <thead>
      <tr>
        <th style="width: 20%;">ID Jenis</th>
        <th style="width: 50%;">Jenis Cucian</th>
        <th style="width: 30%;">Harga / Kg</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($jenis)) : ?>
        <?php foreach ($jenis as $row) : ?>
        <tr>
          <td><?= esc($row['id_jenis']) ?></td>
          <td><?= esc($row['jenis']) ?></td>
          <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
      <?php else : ?>
        <tr>
          <td colspan="3" class="text-center text-muted">Tidak ada data jenis cucian</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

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
