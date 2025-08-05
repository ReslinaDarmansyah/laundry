<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data User - Mr Jeff Laundry</title>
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
      <h5 class="mb-0"><i class="bi bi-people me-2"></i>Data User</h5>
      <div class="header-buttons">
        <a href="<?= base_url('/beranda') ?>" class="btn btn-light btn-sm ms-2"> 
          <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda 
        </a>
        <a href="<?= base_url('user/tambah') ?>" class="btn btn-tambah">
          <i class="bi bi-plus-circle me-1"></i> Tambah User
        </a>
      </div>
    </div>

    <div class="card-body">
      <!-- Search Bar -->
      <div class="mb-3">
        <input type="text" id="searchInput" class="form-control search-input" placeholder="Cari nama user...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle" id="userTable">
          <thead class="table-primary text-center">
            <tr>
              <th>Nama User</th>
              <th>Username</th>
              <th>Email</th>
              <th>Level</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($users)) : ?>
              <?php foreach ($users as $user) : ?>
                <tr>
                  <td><?= esc($user['nama_user']) ?></td>
                  <td><?= esc($user['username']) ?></td>
                  <td><?= esc($user['email']) ?></td>
                  <td class="text-center"><?= esc($user['level_user']) ?></td>
                  <td class="text-center">
                    <a href="<?= base_url('user/edit/' . $user['id_user']) ?>" class="btn btn-sm btn-outline-primary me-1">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="<?= base_url('user/hapus/' . $user['id_user']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">
                      <i class="bi bi-trash"></i> Hapus
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else : ?>
              <tr>
                <td colspan="5" class="text-center">Data user belum tersedia.</td>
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
  const rows = document.querySelectorAll('#userTable tbody tr');

  searchInput.addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();
    rows.forEach(row => {
      const nama = row.querySelector('td:first-child').textContent.toLowerCase();
      row.style.display = nama.includes(keyword) ? '' : 'none';
    });
  });
</script>
</body>
</html>