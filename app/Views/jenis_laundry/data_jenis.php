<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Jenis Cucian - Mr Jeff Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      background-color: #eef3f7;
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      margin-top: 40px;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    .card-header {
      background-color: #0077b6;
      color: white;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
      padding: 1rem 1.5rem;
    }
    .btn-tambah {
      background-color: #00b4d8;
      color: white;
    }
    .btn-tambah:hover {
      background-color: #0096c7;
      color: white;
    }
    .search-input {
      max-width: 300px;
    }
    .header-buttons {
      display: flex;
      gap: 10px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="bi bi-tags me-2"></i>Data Jenis Cucian</h5>
      <div class="header-buttons">
      <a href="<?= base_url('/beranda') ?>" class="btn btn-light btn-sm ms-2"> <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda 
        </a>
        <a href="<?= base_url('jenis-laundry/tambah') ?>" class="btn btn-tambah">
          <i class="bi bi-plus-circle me-1"></i> Tambah Jenis
        </a>
      </div>
    </div>

    <div class="card-body">
      <!-- Search Bar -->
      <div class="mb-3">
        <input type="text" id="searchInput" class="form-control search-input" placeholder="Cari jenis cucian...">
      </div>

      <div class="table-responsive">
      <?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

        <table class="table table-hover table-bordered align-middle" id="jenisTable">
          <thead class="table-primary text-center">
            <tr>
              <th>ID Jenis</th>
              <th>Jenis Cucian</th>
              <th>Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($jenis) && is_array($jenis)) : ?>
              <?php foreach ($jenis as $j) : ?>
                <tr>
                  <td><?= esc($j['id_jenis']) ?></td>
                  <td><?= esc($j['jenis']) ?></td>
                  <td>Rp <?= number_format($j['harga'], 0, ',', '.') ?></td>
                  <td class="text-center">
                    <a href="<?= base_url('jenis-laundry/edit/' . $j['id_jenis']) ?>" class="btn btn-sm btn-outline-primary me-1">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="<?= base_url('jenis-laundry/hapus/' . $j['id_jenis']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                      <i class="bi bi-trash"></i> Hapus
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else : ?>
              <tr>
                <td colspan="4" class="text-center">Data jenis cucian belum tersedia.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Filter JS -->
<script>
  const searchInput = document.getElementById('searchInput');
  const rows = document.querySelectorAll('#jenisTable tbody tr');

  searchInput.addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();
    rows.forEach(row => {
      const jenis = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
      row.style.display = jenis.includes(keyword) ? '' : 'none';
    });
  });
</script>

</body>
</html>
