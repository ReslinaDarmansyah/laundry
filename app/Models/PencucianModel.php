<?php

namespace App\Models;

use CodeIgniter\Model;

class PencucianModel extends Model
{
    protected $table = 'tabelpencucian';
    protected $primaryKey = 'id_pencucian';
    protected $allowedFields = [
        'id_pencucian',
        'id_pelanggan',
        'id_jenis',
        'tgl_masuk',
        'tgl_diambil',
        'berat_cucian',
        'total_harga',
        'status_cucian'
    ];

    public function getAll()
{
    return $this->select('
            tabelpencucian.*,
            pelanggan.nama_pelanggan,
            jenis_laundry.jenis,
            jenis_laundry.harga
        ')
        ->join('pelanggan', 'pelanggan.id_pelanggan = tabelpencucian.id_pelanggan')
        ->join('jenis_laundry', 'jenis_laundry.id_jenis = tabelpencucian.id_jenis')
        ->orderBy('tabelpencucian.id_pencucian', 'DESC') // PENGURUTAN DARI YANG TERAKHIR DIBUAT
        ->asArray()
        ->findAll();
}

public function getAllPaginated($perPage = 10)
{
    return $this->select('
            tabelpencucian.*,
            pelanggan.nama_pelanggan,
            jenis_laundry.jenis,
            jenis_laundry.harga
        ')
        ->join('pelanggan', 'pelanggan.id_pelanggan = tabelpencucian.id_pelanggan')
        ->join('jenis_laundry', 'jenis_laundry.id_jenis = tabelpencucian.id_jenis')
        ->orderBy('tabelpencucian.id_pencucian', 'DESC');
}



    /**
     * Generate ID pencucian otomatis: TR00000001, TR00000002, dst.
     */
    public function generateIDPencucian()
    {
        $last = $this->orderBy('id_pencucian', 'DESC')->first();

        if ($last) {
            $lastId = intval(substr($last['id_pencucian'], 2)); // TR00000020 → 20
            $newId = 'TR' . str_pad($lastId + 1, 8, '0', STR_PAD_LEFT);
        } else {
            $newId = 'TR00000001';
        }

        return $newId;
    }

    public function getByTanggal($tanggalAwal, $tanggalAkhir = null)
{
    $builder = $this->select('
        tabelpencucian.*,
        pelanggan.nama_pelanggan,
        jenis_laundry.jenis,
        jenis_laundry.harga
    ')
    ->join('pelanggan', 'pelanggan.id_pelanggan = tabelpencucian.id_pelanggan')
    ->join('jenis_laundry', 'jenis_laundry.id_jenis = tabelpencucian.id_jenis')
    ->orderBy('tabelpencucian.tgl_masuk', 'DESC');

    if ($tanggalAwal && !$tanggalAkhir) {
        $builder->where('tabelpencucian.tgl_masuk >=', $tanggalAwal . ' 00:00:00')
                ->where('tabelpencucian.tgl_masuk <=', $tanggalAwal . ' 23:59:59');
    } elseif ($tanggalAwal && $tanggalAkhir) {
        $builder->where('tabelpencucian.tgl_masuk >=', $tanggalAwal . ' 00:00:00')
                ->where('tabelpencucian.tgl_masuk <=', $tanggalAkhir . ' 23:59:59');
    }

    return $builder->findAll();
}

public function getByMonth($bulan, $tahun)
    {
        return $this->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->findAll();
    }

    
}