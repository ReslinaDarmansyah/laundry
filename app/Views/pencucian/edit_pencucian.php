<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= esc($judul ?? 'Edit Data Pencucian') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
</head>
<body style="background-color: #f5f7fa; font-family: 'Segoe UI', sans-serif;">

<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><?= esc($judul ?? 'Edit Data Pencucian') ?></h5>s
    </div>
    <div class="card-body">
    <form action="<?= base_url('pencucian/update/' . $pencucian['id_pencucian']) ?>" method="post">
        <input type="hidden" name="id_pencucian" value="<?= esc($pencucian['id_pencucian']) ?>">

        <div class="mb-3">
          <label for="tgl_masuk" class="form-label">Tanggal Masuk</label>
          <input type="text" class="form-control" name="tgl_masuk" id="tgl_masuk" value="<?= esc($pencucian['tgl_masuk']) ?>" readonly>
        </div>

        <div class="mb-3">
          <label for="tgl_diambil" class="form-label">Tanggal Diambil</label>
          <input type="text" class="form-control" name="tgl_diambil" id="tgl_diambil" value="<?= esc($pencucian['tgl_diambil']) ?>" readonly>
        </div>

        <div class="mb-3">
          <label for="id_pelanggan" class="form-label">Nama Pelanggan</label>
          <select class="form-select" name="id_pelanggan" required>
            <option disabled selected>-- Pilih pelanggan --</option>
            <?php foreach ($pelanggan as $row): ?>
              <option value="<?= esc($row['id_pelanggan']) ?>" <?= $pencucian['id_pelanggan'] == $row['id_pelanggan'] ? 'selected' : '' ?>>
                <?= esc($row['nama_pelanggan']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="id_jenis" class="form-label">Jenis Cucian</label>
          <select class="form-select" name="id_jenis" id="id_jenis" onchange="updateHarga()" required>
            <option disabled selected>-- Pilih jenis cucian --</option>
            <?php foreach ($jenis as $j): ?>
              <option value="<?= esc($j['id_jenis']) ?>" data-harga="<?= esc($j['harga']) ?>" <?= $pencucian['id_jenis'] == $j['id_jenis'] ? 'selected' : '' ?>>
                <?= esc($j['jenis']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="harga" class="form-label">Harga / kg</label>
          <input type="number" class="form-control" name="harga" id="harga" value="<?= esc($harga ?? 0) ?>" readonly>
        </div>

        <div class="mb-3">
          <label for="berat_cucian" class="form-label">Berat Cucian (kg)</label>
          <input type="number" step="0.1" class="form-control" name="berat_cucian" id="berat" value="<?= esc($pencucian['berat_cucian']) ?>" oninput="updateTotal()" required>
        </div>

        <div class="mb-3">
          <label for="total_harga" class="form-label">Total Harga</label>
          <input type="number" class="form-control" name="total_harga" id="total" value="<?= esc($pencucian['total_harga']) ?>" readonly>
        </div>

        <div class="mb-3">
          <label for="status_cucian" class="form-label">Status</label>
          <select class="form-select" name="status_cucian" id="status" onchange="checkStatus()" required>
            <?php
              $statusList = ['Di Terima', 'Di Cuci', 'Di Setrika', 'Di Lipat', 'Selesai', 'Di Ambil'];
              foreach ($statusList as $status):
            ?>
              <option value="<?= esc($status) ?>" <?= $pencucian['status_cucian'] == $status ? 'selected' : '' ?>>
                <?= esc($status) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= base_url('pencucian') ?>" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<script>
  function updateHarga() {
    const jenis = document.getElementById('id_jenis');
    const harga = jenis.options[jenis.selectedIndex].getAttribute('data-harga');
    document.getElementById('harga').value = harga || 0;
    updateTotal();
  }

  function updateTotal() {
    const harga = parseFloat(document.getElementById('harga').value) || 0;
    const berat = parseFloat(document.getElementById('berat').value) || 0;
    document.getElementById('total').value = (harga * berat).toFixed(0);
  }

  function checkStatus() {
  const status = document.getElementById('status').value;
  const tglDiambil = document.getElementById('tgl_diambil');
  if (status === "Di Ambil") {
    const today = new Date();
    const formatted = today.getFullYear() + '-' +
                      (today.getMonth() + 1).toString().padStart(2, '0') + '-' +
                      today.getDate().toString().padStart(2, '0');
    tglDiambil.value = formatted;
  }
}


  window.onload = function() {
    updateTotal();
  }
</script>

</body>
</html>
