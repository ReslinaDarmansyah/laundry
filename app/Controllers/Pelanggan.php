<?php

namespace App\Controllers;
use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    public function index()
    {
        $model = new \App\Models\PelangganModel();
        $data['pelanggan'] = $model->findAll();
        return view('pelanggan/data_pelanggan', $data);
    }
    

    public function data()
    {
        $model = new PelangganModel();
        $data['pelanggan'] = $model->findAll();
        return view('pelanggan/data_pelanggan', $data);
    }

    public function form()
{
    $model = new PelangganModel();
    $last = $model->orderBy('id_pelanggan', 'DESC')->first();

    if ($last) {
        $lastIdNumber = (int) substr($last['id_pelanggan'], 1); // Buang 'P'
        $newId = 'P' . str_pad($lastIdNumber + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newId = 'P001';
    }

    return view('pelanggan/form', ['idBaru' => $newId]);
}



    public function simpan()
    {
        $model = new PelangganModel();
        $data = [
            'id_pelanggan'     => $this->request->getPost('id_pelanggan'),
            'nama_pelanggan'   => $this->request->getPost('nama_pelanggan'),
            'alamat_pelanggan' => $this->request->getPost('alamat_pelanggan'),
            'hp_pelanggan'     => $this->request->getPost('hp_pelanggan'),
        ];
        $model->insert($data);
        return redirect()->to(uri: '/pelanggan/data')->with('success', 'Data pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $model = new PelangganModel();
        $data['pelanggan'] = $model->find($id);
        return view('pelanggan/edit_pelanggan', $data);
    }

    public function update($id)
{
    $model = new PelangganModel();

    $data = [
        'id_pelanggan'    => $this->request->getPost('id_pelanggan'),
        'nama_pelanggan'  => $this->request->getPost('nama_pelanggan'),
        'alamat_pelanggan'=> $this->request->getPost('alamat_pelanggan'),
        'hp_pelanggan'    => $this->request->getPost('hp_pelanggan'),
    ];

    $model->update($id, $data);
    return redirect()->to(base_url('pelanggan/data'));
}


public function hapus($id)
{
    $model = new \App\Models\PelangganModel();

    try {
        $model->delete($id);
        return redirect()->to('/pelanggan/data')->with('success', 'Data pelanggan berhasil dihapus');
    } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
        // Tangkap error foreign key
        if (str_contains($e->getMessage(), 'Cannot delete or update a parent row')) {
            return redirect()->to('/pelanggan/data')->with('error', 'Data pelanggan tidak dapat dihapus karena memiliki transaksi.');
        }

        // Untuk error lainnya, lempar ulang
        throw $e;
    }
}

    public function laporan()
    {
        $model = new PelangganModel();
        $data['pelanggan'] = $model->findAll();
        
        // Yang benar:
        return view('laporan/laporan_pelanggan', $data);
    }

}
