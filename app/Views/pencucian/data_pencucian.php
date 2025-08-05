
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Pencucian - Mr Jeff Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon_new.ico') ?>">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <style>
    body {
      background-color: #f4f8fc;
      font-family: 'Segoe UI', sans-serif;
    }
    .form-control-sm { font-size: 0.875rem; }
    .form-label { font-weight: 500; }
    .btn-edit {
      background-color: #d0e6ff; border: 1px solid #b0d4f1;
      color: #0d6efd; font-size: 0.8rem; padding: 3px 10px;
    }
    .btn-hapus {
      background-color: #fcd9d9; border: 1px solid #f5baba;
      color: #dc3545; font-size: 0.8rem; padding: 3px 10px;
    }
    .btn-edit:hover, .btn-hapus:hover { opacity: 0.85; }
    .table thead {
      background-color: #0d6efd;
      color: white;
    }
    .table td, .table th {
      vertical-align: middle;
      font-size: 0.85rem;
    }
    .soft-grey {
      background-color: #eaeaea !important;
    }
  </style>
</head>
<body>
<div class="container mt-4">
  <h3 class="mb-4 text-primary">Transaksi Pencucian</h3>

  <!-- FORM -->
  <form action="/pencucian/store" method="post" class="row g-3 mb-4">
    <div class="col-md-2">
      <label class="form-label">ID Pencucian</label>
      <input type="text" name="id_pencucian" id="id_pencucian" value="<?= $id_pencucian ?>" class="form-control form-control-sm soft-grey" readonly>
    </div>
    <div class="col-md-2">
      <label class="form-label">Tanggal Masuk</label>
      <input type="date" name="tgl_masuk" id="tgl_masuk" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" readonly>
    </div>
    <div class="col-md-2">
      <label class="form-label">Tanggal Diambil</label>
      <input type="date" name="tgl_diambil" id="tgl_diambil" class="form-control form-control-sm soft-grey" readonly>
    </div>
    <div class="col-md-3">
      <label class="form-label">Pelanggan</label>
      <select name="id_pelanggan" class="form-control form-control-sm select2" required>
        <option value="">Pilih Pelanggan</option>
        <?php foreach ($pelanggan as $p): ?>
          <option value="<?= $p['id_pelanggan'] ?>"><?= esc($p['nama_pelanggan']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Jenis Cucian</label>
      <select name="id_jenis" id="id_jenis" class="form-control form-control-sm select2" required>
        <option value="">Pilih Jenis</option>
        <?php foreach ($jenis as $j): ?>
          <option value="<?= $j['id_jenis'] ?>" data-harga="<?= $j['harga'] ?>">
            <?= esc($j['jenis']) ?> (Rp<?= number_format($j['harga']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    
    <div class="col-md-2">
      <label class="form-label">Harga / kg</label>
      <input type="number" id="harga" name="harga" class="form-control form-control-sm soft-grey" readonly>
    </div>
    
    <div class="col-md-2">
      <label class="form-label">Berat (kg)</label>
      <input type="number" id="berat" name="berat_cucian" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-2">
      <label class="form-label">Total Harga</label>
      <input type="number" id="total_harga" name="total_harga" class="form-control form-control-sm soft-grey" readonly>
    </div>
    
    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select name="status_cucian" id="status_cucian" class="form-control form-control-sm" required>
        <option value="">Pilih Status</option>
        <option value="Di Terima">Di Terima</option>
        <option value="Di Cuci">Di Cuci</option>
        <option value="Di Setrika">Di Setrika</option>
        <option value="Di Lipat">Di Lipat</option>
        <option value="Selesai">Selesai</option>
        <option value="Di Ambil">Di Ambil</option>
      </select>
    </div>
    <div class="col-md-1 d-flex align-items-end">
      <button type="submit" class="btn btn-sm btn-primary w-100">Simpan</button>
    </div>
    
    <div class="col-md-1 d-flex align-items-end">
      <a href="/beranda" class="btn btn-sm btn-secondary w-100">Kembali</a>
    </div>
    
  </form>

  <div class="row mb-3">
  <div class="col-md-4">
    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari berdasarkan ID atau Nama Pelanggan...">
  </div>
</div>


  <!-- TABLE -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Tgl Masuk</th>
          <th>Tgl Diambil</th>
          <th>Pelanggan</th>
          <th>Jenis</th>
          <th>Harga</th>
          <th>Berat</th>
          <th>Total</th>
          <th>Status</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pencucian as $t): ?>
          <tr>
            <td><?= $t['id_pencucian'] ?></td>
            <td><?= $t['tgl_masuk'] ?></td>
            <td><?= $t['tgl_diambil'] ?? '-' ?></td>
            <td><?= $t['nama_pelanggan'] ?></td>
            <td><?= $t['jenis'] ?></td>
            <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
            <td><?= $t['berat_cucian'] ?> kg</td>
            <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
            <td><?= $t['status_cucian'] ?></td>
            <td class="text-center">
              <a href="/pencucian/edit/<?= $t['id_pencucian'] ?>" class="btn btn-edit">Edit</a>
              <a href="/pencucian/delete/<?= $t['id_pencucian'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
              <a href="/pencucian/cetakNota/<?= $t['id_pencucian'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">🧾 Cetak Nota</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- JS -->
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: "Ketik untuk mencari...",
      allowClear: true,
      width: '100%'
    });

    // Isi tanggal masuk otomatis saat halaman dibuka
    let jakartaTime = new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
$('#tgl_masuk').val(jakartaTime);

    // Hitung total otomatis
    $('#id_jenis').on('change', function () {
      let harga = $('option:selected', this).data('harga');
      $('#harga').val(harga);
      hitungTotal();
    });

    $('#berat').on('input', function () {
      hitungTotal();
    });

    $('#status_cucian').on('change', function () {
      if ($(this).val() === 'Di Ambil') {
        $('#tgl_diambil').val(today);
      } else {
        $('#tgl_diambil').val('');
      }
    });

    function hitungTotal() {
      let harga = parseFloat($('#harga').val()) || 0;
      let berat = parseFloat($('#berat').val()) || 0;
      $('#total_harga').val(harga * berat);
    }
  });
  // Fitur pencarian berdasarkan ID atau Nama Pelanggan
$('#searchInput').on('keyup', function () {
  let value = $(this).val().toLowerCase();
  $('table tbody tr').filter(function () {
    let id = $(this).find('td:eq(0)').text().toLowerCase();
    let nama = $(this).find('td:eq(3)').text().toLowerCase();
    $(this).toggle(id.includes(value) || nama.includes(value));
  });
});

</script>

</body>
</html>
