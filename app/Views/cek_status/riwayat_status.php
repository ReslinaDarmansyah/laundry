<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Cucian Anda</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom, #e6f3ff, #ffffff);
      position: relative;
      z-index: 1;
    }

    body::before {
      content: "";
      background-image: url('https://cdn.pixabay.com/photo/2020/04/02/17/15/washing-machine-4993696_960_720.jpg');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 600px;
      opacity: 0.05;
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    .container {
      position: relative;
      z-index: 2;
    }

    .timeline {
      list-style: none;
      padding: 0;
      position: relative;
    }

    .timeline::before {
      content: '';
      background: #b0d6ff;
      width: 3px;
      height: 100%;
      position: absolute;
      left: 20px;
      top: 0;
    }

    .timeline-item {
      margin-bottom: 25px;
      padding-left: 50px;
      position: relative;
    }

    .timeline-item::before {
      content: '';
      background: #0d6efd;
      border: 3px solid white;
      border-radius: 50%;
      width: 15px;
      height: 15px;
      position: absolute;
      left: 13px;
      top: 4px;
      box-shadow: 0 0 0 3px #d5eaff;
    }

    .timeline-time {
      font-weight: 600;
      color: #003366;
      display: inline-block;
      margin-right: 15px;
    }

    .timeline-text {
      display: inline-block;
      font-size: 0.95rem;
      color: #333;
    }

    .header-img {
      width: 130px;
    }

    .badge-status {
      font-size: 0.9rem;
      padding: 6px 12px;
    }

    .info-box {
      background: #e8f4ff;
      border-left: 5px solid #0d6efd;
    }

    .section-box {
      background: #ffffff;
    }

    .title-icon {
      width: 20px;
      margin-right: 5px;
    }

    .marquee-box {
      background-color: #d9ecff;
      color: #004080;
      padding: 10px;
      border-radius: 8px;
      font-weight: 600;
      overflow: hidden;
      white-space: nowrap;
      box-shadow: inset 0 0 5px #b0d6ff;
      margin-bottom: 20px;
    }

    .marquee-text {
      display: inline-block;
      animation: scroll-left 12s linear infinite;
    }

    @keyframes scroll-left {
      0%   { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }
  </style>
</head>
<body>
<div class="container py-5">

  <div class="shadow rounded p-4 section-box">

    <!-- ✅ TULISAN BERJALAN DI ATAS GAMBAR, TAPI MASIH DALAM FORM -->
    <div class="marquee-box">
      <div class="marquee-text">
        Terima Kasih Sudah Menggunakan Layanan Mr Jeff Laundry
      </div>
    </div>

    <div class="text-center mb-4">
      <img src="https://png.pngtree.com/png-vector/20240322/ourmid/pngtree-home-service-house-cleaning-and-laundry-wash-png-image_12190003.png" alt="Packing Laundry" class="header-img mb-2">
      <h3 class="text-primary fw-bold">Status Cucian Anda</h3>
    </div>

    <?php
    $statusKalimat = [
      'Di Terima'  => '📥 Cucian Anda sudah diterima dan akan segera diproses.',
      'Di Cuci'    => '🧼 Cucian Anda sedang dicuci dengan bersih dan hati-hati.',
      'Di Lipat'   => '🧺 Cucian Anda sedang dilipat dengan rapi.',
      'Di Setrika' => '🔥 Cucian Anda sedang disetrika hingga halus.',
      'Selesai'    => '✅ Cucian Anda sudah selesai dan siap diambil.',
      'Di Ambil'   => '🛒 Cucian Anda sudah diambil dan siap digunakan.',
    ];

    $statusSekarang = ucwords(strtolower(trim($data['status_cucian'])));
    ?>

    <div class="info-box border rounded p-3 mb-4">
      <p><strong>No Nota:</strong> <?= esc($data['id_pencucian']) ?></p>
      <p><strong>Nama Pelanggan:</strong> <?= esc($data['nama_pelanggan']) ?></p>
      <p><strong>Status Saat Ini:</strong>
        <span class="badge bg-success badge-status">
          <?= esc($statusSekarang) ?>
        </span>
      </p>
      <div class="mt-2">
        <?php if (isset($statusKalimat[$statusSekarang])): ?>
          <div class="alert alert-info mb-0">
            <?= $statusKalimat[$statusSekarang] ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="section-box border rounded p-3">
      <h5 class="mb-3 text-dark fw-bold">
        <img src="https://cdn-icons-png.flaticon.com/512/2983/2983643.png" class="title-icon"> Riwayat Proses:
      </h5>
      <ul class="timeline">
        <?php
        $riwayat = array_reverse($riwayat);
        foreach ($riwayat as $r):
          $status = ucwords(strtolower(trim($r['status'])));
          $waktu = date('d/m/Y H:i', strtotime($r['waktu']));
          $kalimat = $statusKalimat[$status] ?? esc($status);
        ?>
          <li class="timeline-item">
            <div>
              <span class="timeline-time"><?= $waktu ?></span>
              <span class="timeline-text"><?= $kalimat ?></span>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

  </div>

</div>
</body>
</html>
