<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiEvaluasiModel extends Model
{
    protected $table      = 'nilai_evaluasi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'karyawan_id',
        'kriteria_id',
        'nilai',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
