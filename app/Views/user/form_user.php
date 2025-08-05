<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $judul ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body style="background-color: #f5f7fa; font-family: 'Segoe UI', sans-serif;">
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><?= $judul ?></h5>
    </div>
    <div class="card-body">
      <form action="<?= $action ?>" method="post">
        <div class="mb-3">
          <label for="nama_user" class="form-label">Nama User</label>
          <input type="text" class="form-control" id="nama_user" name="nama_user" value="<?= isset($user['nama_user']) ? $user['nama_user'] : '' ?>" required>
        </div>

        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" value="<?= isset($user['username']) ? $user['username'] : '' ?>" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" value="<?= isset($user['email']) ? $user['email'] : '' ?>" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password <?= $edit ? '<small class="text-muted">(kosongkan jika tidak ingin mengubah)</small>' : '' ?></label>
          <input type="password" class="form-control" id="password" name="password" <?= $edit ? '' : 'required' ?>>
        </div>

        <div class="mb-3">
          <label for="level_user" class="form-label">Level</label>
          <select name="level_user" id="level_user" class="form-select" required>
            <option value="">-- Pilih Level --</option>
            <option value="Admin" <?= (isset($user['level_user']) && $user['level_user'] === 'Admin') ? 'selected' : '' ?>>Admin</option>
            <option value="Pemilik" <?= (isset($user['level_user']) && $user['level_user'] === 'Pemilik') ? 'selected' : '' ?>>Pemilik</option>
          </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= base_url('user') ?>" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
