<?php

namespace App\Models;
use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    public $incrementing = false;
    protected $allowedFields = ['id_pelanggan', 'nama_pelanggan', 'alamat_pelanggan', 'hp_pelanggan'];
}
