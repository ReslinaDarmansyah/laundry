<?php

namespace App\Controllers;

use App\Models\JenisModel;

class JenisLaundry extends BaseController
{
    public function index()
    {
        $model = new JenisModel();
        $data['jenis'] = $model->findAll(); // <-- Ini benar: array of array
        return view('jenis_laundry/data_jenis', $data);
    }
    

    public function tambah()
{
    $model = new JenisModel();

    // Ambil ID terakhir
    $last = $model->orderBy('id_jenis', 'DESC')->first();
    if ($last) {
        $lastId = intval(substr($last['id_jenis'], 1));
        $newId = 'J' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $newId = 'J0001';
    }

    $data = [
        'judul' => 'Tambah Jenis Laundry',
        'action' => base_url('jenis-laundry/simpan'),
        'idBaru' => $newId // <--- Tambahkan ini
    ];

    return view('jenis_laundry/tambah', $data);
}


    public function simpan()
    {
        $model = new JenisModel();
        $model->insert([
            'id_jenis' => $this->request->getPost('id_jenis'),
            'jenis'    => $this->request->getPost('jenis'),
            'harga'    => $this->request->getPost('harga')
        ]);
        return redirect()->to('/jenis-laundry');

    }

    public function edit($id)
{
    $model = new JenisModel();
    $data = [
        'judul' => 'Edit Jenis Cucian',
        'jenis' => $model->find($id),
        'action' => base_url('jenis-laundry/update')
    ];
    return view('jenis_laundry/form_edit', $data); // ✅ ganti ke view form_edit
}

public function update()
{
    $model = new JenisModel();
    $data = [
        'jenis' => $this->request->getPost('jenis'),
        'harga' => $this->request->getPost('harga')
    ];
    $id = $this->request->getPost('id_jenis');
    $model->update($id, $data);
    return redirect()->to(base_url('jenis-laundry'));
}


public function hapus($id)
{
    $model = new JenisModel();
    
    try {
        $model->delete($id);
        return redirect()->to('/jenis-laundry')->with('success', 'Data berhasil dihapus.');
    } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
        // Tangani error foreign key
        return redirect()->to('/jenis-laundry')->with('error', 'Data tidak dapat dihapus karena sedang digunakan dalam transaksi.');
    }
}

}
