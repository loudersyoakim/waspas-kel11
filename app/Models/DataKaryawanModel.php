<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\KriteriaBobotModel;

class DataKaryawanModel extends Model
{
    protected $table      = 'data_karyawan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil semua karyawan beserta nilai evaluasi per kriteria,
     * dipivot sehingga hasilnya:
     * [
     *   [
     *     'id' => 1,
     *     'nama' => 'Ahmad',
     *     'nilai_1' => 3.5,    // kriteria_id = 1
     *     'nilai_2' => 4.0,    // kriteria_id = 2
     *     … dst …
     *   ],
     *   …
     * ]
     *
     * @return array
     */
    public function getAllWithNilai(): array
    {
        $kriteriaModel = new KriteriaBobotModel();
        $kriterias    = $kriteriaModel->findAll();

        $karyawans = $this
            ->select('id, nama')
            ->orderBy('nama', 'ASC')
            ->findAll();

        $hasil = [];
        foreach ($karyawans as $k) {
            $row = [
                'id'   => $k['id'],
                'nama' => $k['nama'],
            ];
            foreach ($kriterias as $crt) {
                $row['nilai_' . $crt['id']] = null;
            }
            $hasil[$k['id']] = $row;
        }

        $builder = $this->db->table('nilai_evaluasi');
        $nilaiRows = $builder
            ->select('karyawan_id, kriteria_id, nilai')
            ->get()
            ->getResultArray();

        foreach ($nilaiRows as $n) {
            $kid = $n['karyawan_id'];
            $cid = $n['kriteria_id'];
            if (isset($hasil[$kid])) {
                $hasil[$kid]['nilai_' . $cid] = $n['nilai'];
            }
        }

        return array_values($hasil);
    }
}
