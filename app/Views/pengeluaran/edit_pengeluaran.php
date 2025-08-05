<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Pengeluaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h4>Edit Data Pengeluaran</h4>
    </div>
    <div class="card-body">
      <form action="/pengeluaran/update" method="post">
        <!-- Hidden ID Keluar -->
        <input type="hidden" name="id_keluar" value="<?= $pengeluaran['id_keluar'] ?>">

        <div class="mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= $pengeluaran['tanggal'] ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Keterangan</label>
          <input type="text" name="keterangan" class="form-control" value="<?= esc($pengeluaran['keterangan']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" value="<?= esc($pengeluaran['jumlah']) ?>" required>
        </div>

        <div class="d-flex justify-content-between">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle"></i> Simpan Perubahan
          </button>
          <a href="/pengeluaran" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Kembali
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap Icons (optional) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
