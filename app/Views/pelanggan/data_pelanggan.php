<!-- app/Views/pelanggan/data_pelanggan.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body style="background-color:#f0f6ff;">
<div class="container mt-5">
  <div class="card shadow rounded">
    <div class="card-header text-white bg-primary d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="bi bi-person-lines-fill"></i> Data Pelanggan</h5>
      <div>
        <a href="<?= base_url('pelanggan/form') ?>" class="btn btn-light btn-sm"><i class="bi bi-plus-circle"></i> Tambah Pelanggan</a>
        <a href="<?= base_url('/beranda') ?>" class="btn btn-light btn-sm ms-2"> <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda 
</a>

      </div>
    </div>
    <div class="card-body">
    <?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php elseif (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

      <table class="table table-bordered table-hover">
        <thead class="table-primary">
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>HP</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pelanggan as $row): ?>
            <tr>
              <td><?= $row['id_pelanggan'] ?></td>
              <td><?= $row['nama_pelanggan'] ?></td>
              <td><?= $row['alamat_pelanggan'] ?></td>
              <td><?= $row['hp_pelanggan'] ?></td>
              <td>
                <a href="<?= base_url('pelanggan/edit/'.$row['id_pelanggan']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="<?= base_url('pelanggan/hapus/'.$row['id_pelanggan']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin hapus?')"><i class="bi bi-trash"></i> Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
