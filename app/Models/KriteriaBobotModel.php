<?php

namespace App\Models;

use CodeIgniter\Model;

class KriteriaBobotModel extends Model
{
    protected $table      = 'kriteria';
    protected $primaryKey = 'id';

    protected $allowedFields = ['kriteria', 'bobot_kriteria', 'atribut', 'created_at', 'updated_at'];
    protected $useTimestamps = false;
}
