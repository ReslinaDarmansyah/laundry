<?php

namespace App\Models;

use CodeIgniter\Model;

class PengeluaranModel extends Model
{
    protected $table = 'pengeluaran';
    protected $primaryKey = 'id_keluar';
    protected $allowedFields = ['id_keluar', 'tanggal', 'keterangan', 'jumlah'];

    public function getByMonth($bulan, $tahun)
    {
        return $this->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->findAll();
    }

    public function getByYear($tahun)
    {
        return $this->where('YEAR(tanggal)', $tahun)
                    ->findAll();
    }
    
}
