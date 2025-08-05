<?php

namespace App\Controllers;

use App\Models\PencucianModel;
use App\Models\RiwayatModel;
use App\Models\PelangganModel;

class CekStatus extends BaseController
{
    public function index()
    {
        return view('cek_status/form');
    }

    public function cari()
    {
        $id = $this->request->getPost('id_pencucian');

        if (!$id) {
            return view('cek_status/form', ['error' => 'Silakan masukkan ID cucian.']);
        }

        $pencucianModel = new PencucianModel();
        $riwayatModel = new RiwayatModel();

        // Join ke tabel pelanggan agar dapat nama pelanggan
        $cucian = $pencucianModel
            ->select('tabelpencucian.*, pelanggan.nama_pelanggan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = tabelpencucian.id_pelanggan')
            ->where('tabelpencucian.id_pencucian', $id)
            ->first();

        if (!$cucian) {
            return view('cek_status/form', ['error' => 'Data dengan ID tersebut tidak ditemukan.']);
        }

        $riwayat = $riwayatModel
            ->where('id_pencucian', $id)
            ->orderBy('waktu', 'ASC')
            ->findAll();

        return view('cek_status/riwayat_status', [
            'data' => $cucian,
            'riwayat' => $riwayat
        ]);
    }
}
