<!-- app/Views/pelanggan/tambah_pelanggan.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      background: linear-gradient(to right, #dfefff, #f5f9ff);
    }
    .form-control:focus {
      border-color: #4a90e2;
      box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
    }
    .form-label {
      font-weight: 500;
    }
    .btn-primary:hover {
      background-color: #357ab7;
    }
    .btn-secondary:hover {
      background-color: #6c757d;
    }
    h3 {
      background: linear-gradient(to right, #3b82f6, #60a5fa);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 600;
    }
  </style>
</head>
<body>
<div class="container mt-5 bg-white p-4 rounded shadow-sm">
  <h3 class="mb-4">Tambah Data Pelanggan</h3>
  <form action="<?= base_url('pelanggan/simpan') ?>" method="post">
  <div class="mb-3">
  <label for="id_pelanggan" class="form-label">ID Pelanggan</label>
  <input type="text" class="form-control" name="id_pelanggan" value="<?= $idBaru ?>" readonly>
</div>
    <div class="mb-3">
      <label for="nama_pelanggan" class="form-label">Nama</label>
      <input type="text" class="form-control" name="nama_pelanggan" required>
    </div>
    <div class="mb-3">
      <label for="alamat_pelanggan" class="form-label">Alamat</label>
      <input type="text" class="form-control" name="alamat_pelanggan" required>
    </div>
    <div class="mb-3">
      <label for="hp_pelanggan" class="form-label">No. HP</label>
      <input type="text" class="form-control" name="hp_pelanggan" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= base_url('pelanggan/data') ?>" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
