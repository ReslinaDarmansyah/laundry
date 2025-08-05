<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lupa Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      background: linear-gradient(to right, #74ebd5, #acb6e5);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
      padding: 30px;
      max-width: 500px;
      width: 100%;
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="text-center mb-3">
      <h4><i class="bi bi-lock-fill text-primary"></i> Lupa Password</h4>
      <p class="text-muted">Masukkan email untuk menerima link reset</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('reset-password/kirim-link') ?>" method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Email Anda</label>
        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-envelope-fill me-1"></i> Kirim Link Reset
      </button>
    </form>

    <div class="text-center mt-3">
      <a href="<?= base_url('login') ?>" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Kembali ke Login
      </a>
    </div>
  </div>

</body>
</html>
