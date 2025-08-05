<?php

namespace App\Controllers;

use App\Models\PengeluaranModel;

class Pengeluaran extends BaseController
{
    public function index()
    {
        $pengeluaranModel = new PengeluaranModel();

        $pengeluaran['pengeluaran'] = $pengeluaranModel->findAll();
        $last = $pengeluaranModel->orderBy('id_keluar', 'DESC')->first();

        if ($last) {
            $lastIdNumber = (int) substr($last['id_keluar'], 1); // Buang 'P'
            $newId = 'K' . str_pad($lastIdNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newId = 'K0001';
        }

        $data=[
            'title' => 'Pengeluaran',
            'pengeluaran' => $pengeluaran['pengeluaran'],
            'newId' => $newId
        ];

        return view('pengeluaran/data_pengeluaran', $data);
        
    }

    public function simpan()
    {
        $model = new PengeluaranModel();
        $data = $this->request->getPost();

        $model->insert($data);
        return redirect()->to('/pengeluaran');
    }

    public function edit($id)
    {
        $pengeluaranModel = new PengeluaranModel();

        $data['pengeluaran'] = $pengeluaranModel->find($id);

        return view('pengeluaran/edit_pengeluaran', $data);
    }

    public function update()
    {
        $model = new PengeluaranModel();
        $id = $this->request->getPost('id_keluar');

        $data = [
            'tanggal'    => $this->request->getPost('tanggal'),
            'keterangan' => $this->request->getPost('keterangan'),
            'jumlah'     => $this->request->getPost('jumlah')
        ];

        $model->update($id, $data);
        return redirect()->to('/pengeluaran');
    }

    public function hapus($id)
    {
        $model = new PengeluaranModel();
        $model->delete($id);
        return redirect()->to('/pengeluaran');
    }
}
