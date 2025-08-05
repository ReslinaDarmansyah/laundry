<?php

namespace App\Controllers;
use App\Models\PelangganModel;
use App\Models\UserModel;
use App\Models\JenisModel;
use App\Models\PengeluaranModel;
use App\Models\PencucianModel;



class Laporan extends BaseController
{
    public function laporan()
{
    $model = new PelangganModel();

    $data = [
        'pelanggan' => $model->paginate(5, 'default'), // tampil 15 data per halaman
        'pager'     => $model->pager,                   // ← penting!
        'activePage' => 'laporan_pelanggan'
    ];

    return view('laporan/laporan_pelanggan', $data);
}


    public function laporanUser()
{
    $model = new UserModel();
    $data['user'] = $model->findAll();
    return view('laporan/laporan_user', $data);
}


public function laporanJenisLaundry()
{
    $model = new JenisModel();
    $data['jenis'] = $model->findAll();

    return view('laporan/laporan_jenis', $data);
}


public function formPengeluaran()
{
    return view('laporan/tampilan_laporan');
}

public function pengeluaranBulan()
{
    $bulan = $this->request->getPost('bulan');
    $tahun = $this->request->getPost('tahun');

    $model = new PengeluaranModel();
    $data['pengeluaran'] = $model->getByMonth($bulan, $tahun);
    $data['bulanNama'] = date('F', mktime(0, 0, 0, $bulan, 10));
    $data['tahun'] = $tahun;
   

    return view('laporan/laporan_pengeluaran_bulan', $data);
}

public function pengeluaranTahun()
{
    $tahun = $this->request->getPost('tahun');

    $model = new PengeluaranModel();
    $data['judul'] = 'Laporan Pengeluaran Tahun ' . $tahun;
    $data['pengeluaran'] = $model->where('YEAR(tanggal)', $tahun)->findAll();
    $data['tahun'] = $tahun; // Tambahkan ini agar tidak undefined di view

    return view('laporan/laporan_pengeluaran_tahun', $data);
}

//Laporan Pencucian Tanggal,Bulan,Tahun

public function tampilanLaporanPencucian()
{
    return view('laporan/tampilan_laporan_pencucian');
}

public function pencucianTanggal()
{
    $request = \Config\Services::request();
    $model = new PencucianModel();

    $tanggalAwal = $request->getPost('tanggal_mulai');
    $tanggalAkhir = $request->getPost('tanggal_selesai');

    $hasil = [];
    $pesan = '';

    if ($tanggalAwal && !$tanggalAkhir) {
        $hasil = $model->getByTanggal($tanggalAwal);
        if (empty($hasil)) {
            $pesan = 'Tidak ada data pencucian pada tanggal tersebut.';
        }
    } elseif ($tanggalAwal && $tanggalAkhir) {
        $hasil = $model->getByTanggal($tanggalAwal, $tanggalAkhir);
        if (empty($hasil)) {
            $pesan = 'Tidak ada data pencucian dalam rentang tanggal tersebut.';
        }
    } else {
        $pesan = 'Silakan masukkan tanggal terlebih dahulu.';
    }

    return view('laporan/laporan_pencucian_tanggal', [
        'hasil' => $hasil,
        'tanggal_awal' => $tanggalAwal,
        'tanggal_akhir' => $tanggalAkhir,
        'pesan' => $pesan
    ]);
}


public function pencucianBulan()
{
    $bulan = $this->request->getPost('bulan');
    $tahun = $this->request->getPost('tahun');

    $model = new PencucianModel();

    $data['pencucian'] = $model->where('MONTH(tgl_masuk)', $bulan)
        ->where('YEAR(tgl_masuk)', $tahun)
        ->join('pelanggan', 'pelanggan.id_pelanggan = tabelpencucian.id_pelanggan')
        ->join('jenis_laundry', 'jenis_laundry.id_jenis = tabelpencucian.id_jenis')
        ->select('tabelpencucian.*, pelanggan.nama_pelanggan, jenis_laundry.jenis, jenis_laundry.harga')
        ->orderBy('tgl_masuk', 'ASC')
        ->findAll();

    $data['bulan'] = $bulan;
    $data['tahun'] = $tahun;

    return view('laporan/laporan_pencucian_bulan', $data);
}

public function pencucianTahun()
{
    $tahun = $this->request->getPost('tahun');

    $model = new PencucianModel();
    $dataPencucian = $model
        ->select('tabelpencucian.*, pelanggan.nama_pelanggan, jenis_laundry.jenis, jenis_laundry.harga')
        ->join('pelanggan', 'pelanggan.id_pelanggan = tabelpencucian.id_pelanggan')
        ->join('jenis_laundry', 'jenis_laundry.id_jenis = tabelpencucian.id_jenis')
        ->where('YEAR(tgl_masuk)', $tahun)
        ->findAll();

    // Format tanggal masuk dan tanggal diambil
    foreach ($dataPencucian as &$item) {
        $item['tgl_masuk'] = date('Y-m-d', strtotime($item['tgl_masuk']));
        $item['tgl_diambil'] = empty($item['tgl_diambil']) || $item['tgl_diambil'] == '0000-00-00'
            ? '0000-00-00'
            : date('Y-m-d', strtotime($item['tgl_diambil']));
    }

    $data['judul'] = 'Laporan Pencucian Tahun ' . $tahun;
    $data['tahun'] = $tahun;
    $data['pencucian'] = $dataPencucian;

    return view('laporan/laporan_pencucian_tahun', $data);
}



}