<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatModel extends Model
{
    protected $table = 'riwayat_status';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_pencucian', 'status', 'waktu'];
}
