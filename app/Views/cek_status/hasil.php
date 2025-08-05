<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Cucian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">Riwayat Cucian Anda</h2>

  <div class="card mb-4 p-3">
    <p><strong>ID Cucian:</strong> <?= $cucian['id_pencucian'] ?></p>
    <p><strong>Nama Pelanggan:</strong> <?= $cucian['nama_pelanggan'] ?? $cucian['id_pelanggan'] ?></p>
    <p><strong>Status Saat Ini:</strong> <?= $cucian['status_cucian'] ?></p>
  </div>

  <div class="card p-3">
    <h5>Riwayat Proses:</h5>
    <?php if (!empty($riwayat)) : ?>
      <ul class="list-group">
        <?php foreach ($riwayat as $r): ?>
          <li class="list-group-item">
            <strong><?= date('d/m/Y H:i', strtotime($r['waktu'])) ?>:</strong>
            <?= esc($r['status']) ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="text-muted">Belum ada riwayat proses untuk cucian ini.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
