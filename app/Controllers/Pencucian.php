<?php

namespace App\Controllers;

use App\Models\PencucianModel;
use App\Models\JenisModel;
use App\Models\PelangganModel;
use App\Models\RiwayatModel;

class Pencucian extends BaseController
{
    public function index()
{
    date_default_timezone_set('Asia/Jakarta');

    $model = new PencucianModel();

    // Generate ID otomatis berdasarkan tanggal (TR25080501, dst)
    $today = date('ymd');
    $like = 'TR' . $today;
    $last = $model->like('id_pencucian', $like, 'after')->orderBy('id_pencucian', 'DESC')->first();

    if ($last) {
        $lastNumber = (int)substr($last['id_pencucian'], -2); // ambil 2 digit terakhir
        $nextNumber = str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);
    } else {
        $nextNumber = '01';
    }

    $id_pencucian = 'TR' . $today . $nextNumber;

    // AMBIL DATA PAGINATED
    $pencucian = $model->getAllPaginated()->paginate(10, 'default'); // 10 data per halaman
    $pager = $model->pager;

    $data = [
        'pencucian' => $pencucian,
        'pager' => $pager,
        'pelanggan' => (new PelangganModel())->findAll(),
        'jenis' => (new JenisModel())->findAll(),
        'id_pencucian' => $id_pencucian,
    ];

    return view('pencucian/data_pencucian', $data);
}


    private function generateIdPencucian()
    {
        $db = \Config\Database::connect();
        $date = date('ymd');
        $prefix = 'TR' . $date;

        $builder = $db->table('tabelpencucian');
        $builder->like('id_pencucian', $prefix, 'after');
        $builder->orderBy('id_pencucian', 'DESC');
        $last = $builder->get()->getRowArray();

        $lastNumber = 0;
        if ($last && isset($last['id_pencucian'])) {
            $lastNumber = (int)substr($last['id_pencucian'], -2);
        }

        $newNumber = str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);
        return $prefix . $newNumber;
    }

    public function store()
    {
        
        $model = new PencucianModel();
        $riwayatModel = new RiwayatModel();
    
        $id_pencucian = $this->request->getPost('id_pencucian');
        $status = $this->request->getPost('status_cucian') ?? 'Di Terima';
    
        $data = [
            'id_pencucian'    => $id_pencucian,
            'id_pelanggan'    => $this->request->getPost('id_pelanggan'),
            'id_jenis'        => $this->request->getPost('id_jenis'),
            'tgl_masuk'       => date('Y-m-d'),
            'tgl_selesai'     => '0000-00-00',
            'berat_cucian'    => $this->request->getPost('berat_cucian'),
            'total_harga'     => $this->request->getPost('total_harga'),
            'status_cucian'   => $status,
            'tgl_diambil'     => '0000-00-00'
        ];
    
        // Simpan ke tabel pencucian
        $model->insert($data);
    
        // Cek apakah status awal sudah pernah dicatat
        $sudahAda = $riwayatModel
            ->where('id_pencucian', $id_pencucian)
            ->where('status', $status)
            ->first();
    
        // Simpan status awal ke riwayat_status jika belum ada
        if (!$sudahAda) {
            $riwayatModel->insert([
                'id_pencucian' => $id_pencucian,
                'status'       => $status,
                'waktu'        => date('Y-m-d H:i:s')
            ]);
        }
    
        return redirect()->to('/pencucian');
    }
    

    public function update()
{
    $model = new PencucianModel();
    $riwayatModel = new RiwayatModel();
    $id = $this->request->getPost('id_pencucian');
    $statusBaru = $this->request->getPost('status_cucian');

    // Ambil data sebelumnya
    $sebelumnya = $model->find($id);

    // Perbaikan tgl_diambil: hanya isi jika status jadi "Di Ambil" dan belum ada tanggal sebelumnya
    $tgl_diambil = $sebelumnya['tgl_diambil'];
    if ($statusBaru == 'Di Ambil' && ($tgl_diambil == null || $tgl_diambil == '0000-00-00')) {
        $tgl_diambil = date('Y-m-d');
    }

    $data = [
        'tgl_masuk'     => $sebelumnya['tgl_masuk'],
        'tgl_diambil'   => $tgl_diambil,
        'id_pelanggan'  => $this->request->getPost('id_pelanggan'),
        'id_jenis'      => $this->request->getPost('id_jenis'),
        'berat_cucian'  => $this->request->getPost('berat_cucian'),
        'total_harga'   => $this->request->getPost('total_harga'),
        'status_cucian' => $statusBaru
    ];

    $model->update($id, $data);

    // Simpan ke riwayat hanya jika status berubah
    $riwayatTerakhir = $riwayatModel
        ->where('id_pencucian', $id)
        ->orderBy('waktu', 'DESC')
        ->first();

    if (!$riwayatTerakhir || $riwayatTerakhir['status'] != $statusBaru) {
        $riwayatModel->insert([
            'id_pencucian' => $id,
            'status'       => $statusBaru,
            'waktu'        => date('Y-m-d H:i:s')
        ]);
    }

    return redirect()->to('/pencucian')->with('success', 'Data berhasil diperbarui');
}


    public function edit($id)
    {
        $pencucianModel = new PencucianModel();
        $jenisModel = new JenisModel();
        $pelangganModel = new PelangganModel();

        $pencucian = $pencucianModel->find($id);
        $jenis = $jenisModel->find($pencucian['id_jenis']);

        $data = [
            'pencucian' => $pencucian,
            'jenis' => $jenisModel->findAll(),
            'harga' => $jenis['harga'],
            'pelanggan' => $pelangganModel->findAll()
        ];

        return view('pencucian/edit_pencucian', $data);
    }

    public function hapus($id)
    {
        $model = new PencucianModel();
        $model->delete($id);
        return redirect()->to('/pencucian');
    }

    public function cetakNota($id_pencucian)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tabelpencucian');
        $builder->select('tabelpencucian.*, pelanggan.nama_pelanggan, jenis_laundry.jenis, jenis_laundry.harga');
        $builder->join('pelanggan', 'pelanggan.id_pelanggan = tabelpencucian.id_pelanggan');
        $builder->join('jenis_laundry', 'jenis_laundry.id_jenis = tabelpencucian.id_jenis');
        $builder->where('tabelpencucian.id_pencucian', $id_pencucian);

        $nota = $builder->get()->getRowArray();

        if ($nota) {
            return view('pencucian/cetak_nota', ['nota' => $nota]);
        } else {
            return redirect()->to('/pencucian')->with('error', 'Nota tidak ditemukan.');
        }
    }
}
