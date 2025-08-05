<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cek Status Cucian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      background-color: #f1f6fa;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px 20px;
    }
    .form-container {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      max-width: 500px;
      margin: auto;
    }
    .form-title {
      text-align: center;
      margin-bottom: 20px;
      color: #0d6efd;
    }
    .btn-back {
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h4 class="form-title">Cek Status Cucian Anda</h4>

    <?php if (isset($error)) : ?>
      <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <form action="<?= base_url('/cekstatus/cari') ?>" method="post">
      <div class="mb-3">
        <label for="id_pencucian" class="form-label">No Nota</label>
        <input type="text" name="id_pencucian" class="form-control" placeholder="Contoh: TR25070101" required>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Lihat Status</button>
      </div>
      <div class="alert alert-info mt-3 text-center">
        Masukkan No Nota Anda untuk melihat status cucian.
      </div>
      <div class="btn-back text-start">
        <a href="<?= base_url('/') ?>" class="btn btn-secondary">← Kembali</a>
      </div>
    </form>
  </div>

</body>
</html>
