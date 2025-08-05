<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Mr Jeff Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      margin: 0;
      padding: 0;
      background: url('<?= base_url("assets/img/bg-laundry.jpg") ?>') no-repeat center center fixed;
      background-size: cover;
      font-family: Arial, sans-serif;
    }

    .login-wrapper {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.8);
      padding: 30px 40px;
      border-radius: 12px;
      width: 360px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }

    .login-box h4 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: bold;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-login {
  background-color: rgb(27, 133, 239) !important;  /* biru custom */
  color: white !important;                         /* pastikan teks tetap putih */
  border: none;
  transition: background-color 0.3s ease;
}

    .btn-login:hover {
      background-color: #1c86ee;
    }

    .forgot-link {
      text-align: center;
      margin-top: 12px;
    }

    .logo {
      display: block;
      margin: 0 auto 20px;
      width: 80px;
    }

    @media (max-width: 420px) {
      .login-box {
        width: 90%;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

<div class="login-wrapper">
  <div class="login-box">

    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Laundry" class="logo">

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('login/proses') ?>" method="post">
     <!-- Bootstrap CSS & Icons (jika belum ada) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<div class="mb-3">
  <label for="username" class="form-label">Username</label>
  <div class="input-group rounded-pill shadow-sm">
    <span class="input-group-text bg-white border-end-0">
      <i class="bi bi-person-fill"></i>
    </span>
    <input type="text" name="username" id="username" class="form-control border-start-0" placeholder="Masukkan username" required>
  </div>
</div>


 <!-- Bootstrap Icon & CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<div class="mb-3">
  <label for="password" class="form-label">Kata Sandi</label>
  <div class="input-group rounded-pill shadow-sm">
    <span class="input-group-text bg-white border-end-0">
      <i class="bi bi-lock-fill"></i>
    </span>
    <input type="password" name="password" class="form-control border-start-0 border-end-0" id="password" placeholder="Masukkan password" required>
    <span class="input-group-text bg-white border-start-0">
      <i class="bi bi-eye-slash" id="togglePassword" style="cursor: pointer;"></i>
    </span>
  </div>
</div>


<button type="submit" class="btn btn-login text-white w-100">Login</button>
    </form>

    <div class="forgot-link">
      <a href="<?= base_url('lupa-password') ?>">Lupa Password?</a>
    </div>
  </div>
</div>
<!-- Script Toggle Mata -->
<script>
  const passwordInput = document.getElementById("password");
  const toggleIcon = document.getElementById("togglePassword");

  toggleIcon.addEventListener("click", function () {
    const type = passwordInput.type === "password" ? "text" : "password";
    passwordInput.type = type;
    this.classList.toggle("bi-eye");
    this.classList.toggle("bi-eye-slash");
  });
</script>

</body>
</html>
