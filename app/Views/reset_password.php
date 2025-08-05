<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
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
    .password-wrapper {
      position: relative;
    }
    .password-wrapper .toggle-password {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
      color: #6c757d;
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="text-center mb-3">
      <h4><i class="bi bi-shield-lock-fill text-success"></i> Reset Password</h4>
      <p class="text-muted">Masukkan password baru Anda</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('reset-password/update') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= esc($token) ?>">

      <div class="mb-3 password-wrapper">
        <label>Password Baru</label>
        <input type="password" name="new_password" class="form-control" id="new_password" required>
        <i class="bi bi-eye toggle-password" toggle="#new_password"></i>
      </div>

      <div class="mb-3 password-wrapper">
        <label>Konfirmasi Password</label>
        <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
        <i class="bi bi-eye toggle-password" toggle="#confirm_password"></i>
      </div>

      <button type="submit" class="btn btn-success w-100">Ubah Password</button>
    </form>

    <div class="text-center mt-3">
      <a href="<?= base_url('login') ?>" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Kembali ke Login
      </a>
    </div>
  </div>

  <script>
    document.querySelectorAll('.toggle-password').forEach(function (icon) {
      icon.addEventListener('click', function () {
        const input = document.querySelector(this.getAttribute('toggle'));
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
      });
    });
  </script>

</body>
</html>
