<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Laporan Pencucian Masuk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      background-color: #f1f3f5;
      font-family: 'Segoe UI', sans-serif;
    }

    .container {
      margin-top: 60px;
      max-width: 650px;
      background: white;
      padding: 0;
      border-radius: 10px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }

    .header {
      background: linear-gradient(135deg, #495057, #212529);
      color: white;
      padding: 25px 20px;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      text-align: center;
    }

    .header i {
      font-size: 2.2rem;
      margin-bottom: 5px;
    }

    .header-title {
      font-size: 1.3rem;
      font-weight: 500;
    }

    .content {
      padding: 30px;
    }

    h5 {
      margin-top: 20px;
      margin-bottom: 20px;
      font-weight: 600;
      border-bottom: 1px solid #dee2e6;
      padding-bottom: 6px;
      font-size: 1.1rem;
      color: #343a40;
    }

    .form-label {
      font-size: 0.95rem;
      font-weight: 500;
    }

    .btn-kembali {
      margin-top: 30px;
      display: block;
      width: 100%;
    }

    @media (max-width: 576px) {
      .content {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <i class="bi bi-bar-chart-line-fill"></i>
      <div class="header-title">Form Laporan Pengeluaran</div>
    </div>

    <div class="content">

      <h5>Laporan Per Bulan</h5>
      <form action="<?= base_url('laporan/laporan_pengeluaran_bulan') ?>" method="post">
        <div class="mb-3">
          <label for="bulan" class="form-label">Bulan</label>
          <select name="bulan" id="bulan" class="form-select" required>
            <option value="">-- Pilih Bulan --</option>
            <?php for ($i = 1; $i <= 12; $i++): ?>
              <option value="<?= $i ?>"><?= date('F', mktime(0, 0, 0, $i, 10)) ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun</label>
          <input type="number" name="tahun" id="tahun" class="form-control" min="2000" max="<?= date('Y') ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Tampilkan Laporan Bulanan</button>
      </form>

      <h5>Laporan Per Tahun</h5>
      <form action="<?= base_url('laporan/laporan_pengeluaran_tahun') ?>" method="post">
        <div class="mb-3">
          <label for="tahun_tahun" class="form-label">Tahun</label>
          <input type="number" name="tahun" id="tahun_tahun" class="form-control" min="2000" max="<?= date('Y') ?>" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Tampilkan Laporan Tahunan</button>
      </form>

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

<a href="<?= $linkKembali ?>" class="btn btn-secondary w-100 mt-3" style="background-color: #d3d3d3; border-color: #d3d3d3;">
  <i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Beranda
</a>
    </div>
  </div>
</body>
</html>
