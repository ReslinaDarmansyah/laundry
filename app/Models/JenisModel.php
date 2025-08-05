<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisModel extends Model
{
    protected $table = 'jenis_laundry';
    protected $primaryKey = 'id_jenis';
    protected $allowedFields = ['id_jenis', 'jenis', 'harga'];
}
