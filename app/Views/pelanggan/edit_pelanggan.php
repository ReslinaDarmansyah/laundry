<!-- app/Views/pelanggan/edit_pelanggan.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body style="background-color:#f5f9ff;">
<div class="container mt-5 bg-white p-4 rounded shadow-sm">
  <h3 class="mb-4">Edit Data Pelanggan</h3>
  <form action="<?= base_url('pelanggan/update/' . $pelanggan['id_pelanggan']) ?>" method="post">

    <input type="hidden" name="old_id_pelanggan" value="<?= $pelanggan['id_pelanggan'] ?>">

    <div class="mb-3">
      <label class="form-label">ID Pelanggan</label>
      <input type="text" class="form-control" name="id_pelanggan" value="<?= $pelanggan['id_pelanggan'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" class="form-control" name="nama_pelanggan" value="<?= $pelanggan['nama_pelanggan'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <input type="text" class="form-control" name="alamat_pelanggan" value="<?= $pelanggan['alamat_pelanggan'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">No. HP</label>
      <input type="text" class="form-control" name="hp_pelanggan" value="<?= $pelanggan['hp_pelanggan'] ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="<?= base_url('pelanggan/data') ?>" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
