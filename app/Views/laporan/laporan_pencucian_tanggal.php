<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Pencucian</title>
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
      width: 900px;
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

    .tanggal-info {
      text-align: left;
      font-size: 13px;
      margin-bottom: 10px;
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
      <h3 style="margin-bottom: 3px;">Laporan Pencucian Masuk Per Tanggal</h3>
    </div>
  </div>

  <div class="tanggal-info">
    <?php if (!empty($tanggal_awal) && empty($tanggal_akhir)) : ?>
      Tanggal: <?= date('Y-m-d', strtotime($tanggal_awal)) ?>
    <?php elseif (!empty($tanggal_awal) && !empty($tanggal_akhir)) : ?>
      Tanggal: <?= date('Y-m-d', strtotime($tanggal_awal)) ?> s.d <?= date('Y-m-d', strtotime($tanggal_akhir)) ?>
    <?php else : ?>
      Tanggal tidak tersedia
    <?php endif; ?>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>ID</th>
        <th>Tanggal Masuk</th>
        <th>Tanggal Diambil</th>
        <th>Nama Pelanggan</th>
        <th>Jenis</th>
        <th>Harga</th>
        <th>Berat</th>
        <th>Status</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $total = 0;
        if (!empty($hasil)) :
          $no = 1;
          foreach ($hasil as $row) :
            $total += $row['total_harga'];
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($row['id_pencucian']) ?></td>
          <td><?= date('Y-m-d', strtotime($row['tgl_masuk'])) ?></td>
          <td><?= $row['tgl_diambil']; ?></td>
          <td><?= esc($row['nama_pelanggan']) ?></td>
          <td><?= esc($row['jenis']) ?></td>
          <td><?= esc($row['harga']) ?></td>
          <td><?= esc($row['berat_cucian']) ?> Kg</td>
          <td><?= esc($row['status_cucian']) ?></td>
          <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
        </tr>
      <?php endforeach; ?>
        <tr>
          <td colspan="9" style="text-align:right; background-color:#A0DAD4;"><strong>Total Keseluruhan</strong></td>
          <td style="background-color:#A0DAD4;"><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
        </tr>
      <?php else : ?>
        <tr>
          <td colspan="9">Tidak ada data pencucian</td>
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
  <a href="<?= base_url('laporan/tampilan_laporan_pencucian') ?>" class="btn">
    <i class="bi bi-arrow-left-circle-fill"></i> Kembali
  </a>
  <a href="#" onclick="window.print();" class="btn">
    <i class="bi bi-printer-fill"></i> Cetak
  </a>
</div>

</body>
</html>
