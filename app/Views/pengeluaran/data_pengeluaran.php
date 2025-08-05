<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Pengeluaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body style="background-color: #f0f4fa;">
<div class="container mt-5">
  <div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="bi bi-cash-coin me-2"></i>Data Pengeluaran</h5>
      <a href="/beranda" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda
      </a>
    </div>
    <div class="card-body">

      <!-- Form Input Pengeluaran -->
      <form action="/pengeluaran/simpan" method="post" class="row g-3 mb-4">
        <div class="col-md-2">
          <label class="form-label">ID Keluar</label>
          <input type="text" name="id_keluar" class="form-control" value="<?= $newId ?>" readonly>>
        </div>
        <div class="col-md-2">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Keterangan</label>
          <input type="text" name="keterangan" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" class="form-control">
        </div>
        <div class="col-md-12">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save2"></i> Simpan
          </button>
        </div>
      </form>

      <!-- Tabel Data Pengeluaran -->
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-primary text-center">
            <tr>
              <th>ID</th>
              <th>Tanggal</th>
              <th>Keterangan</th>
              <th>Jumlah</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody class="align-middle">
            <?php foreach ($pengeluaran as $p): ?>
              <tr>
                <td><?= esc($p['id_keluar']) ?></td>
                <td><?= date('d-m-Y', strtotime($p['tanggal'])) ?></td>
                <td><?= esc($p['keterangan']) ?></td>
                <td>Rp <?= number_format($p['jumlah'], 0, ',', '.') ?></td>
                <td class="text-center">
                  <a href="/pengeluaran/edit/<?= $p['id_keluar'] ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="/pengeluaran/hapus/<?= $p['id_keluar'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($pengeluaran)): ?>
              <tr>
                <td colspan="5" class="text-center text-muted">Belum ada data pengeluaran.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
</body>
</html>
