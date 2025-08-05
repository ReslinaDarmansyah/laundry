<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= esc($judul ?? 'Edit Jenis Cucian') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body style="background-color: #f5f7fa; font-family: 'Segoe UI', sans-serif;">
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><?= esc($judul ?? 'Edit Jenis Cucian') ?></h5>
    </div>
    <div class="card-body">
      <form action="<?= esc($action ?? '') ?>" method="post">
        <input type="hidden" name="id_jenis" value="<?= esc($jenis['id_jenis']) ?>">

        <div class="mb-3">
          <label for="jenis" class="form-label">Jenis Cucian</label>
          <input type="text" class="form-control" name="jenis" id="jenis" value="<?= esc($jenis['jenis']) ?>" required>
        </div>

        <div class="mb-3">
          <label for="harga" class="form-label">Harga</label>
          <input type="number" class="form-control" name="harga" id="harga" value="<?= esc($jenis['harga']) ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= base_url('jenis-laundry') ?>" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
