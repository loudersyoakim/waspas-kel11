<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\KriteriaBobotModel;
use App\Models\DataKaryawanModel;
use App\Models\NilaiEvaluasiModel;

class WaspasController extends BaseController
{
    protected $dataKaryawanModel;
    protected $kriteriaModel;
    protected $nilaiModel;

    public function __construct()
    {
        $this->dataKaryawanModel = new DataKaryawanModel();
        $this->kriteriaModel     = new KriteriaBobotModel();
        $this->nilaiModel        = new NilaiEvaluasiModel();
    }

    public function beranda()
    {

        return view('waspas/beranda');
    }

    public function metodeWaspas()
    {
        // 1. Ambil master data
        $kriterias       = $this->kriteriaModel->findAll();        // [ ['id','kriteria','atribut','bobot_kriteria'], ... ]
        $data_karyawan   = $this->dataKaryawanModel->getAllWithNilai();
        $nilai_evaluasi  = $this->nilaiModel->findAll();            // [ ['karyawan_id','kriteria_id','nilai'], ... ]

        // 2. Hitung Total Bobot & Bobot Ternormalisasi
        $totalNorm = 0;
        $totalBobot = array_sum(array_column($kriterias, 'bobot_kriteria'));
        foreach ($kriterias as &$k) {
            $k['bobot_norm'] = $totalBobot > 0
                ? $k['bobot_kriteria'] / $totalBobot
                : 0;
            $totalNorm += $k['bobot_norm'];
        }
        unset($k);

        // 3. Group nilai_evaluasi per kriteria_id untuk cari max/min
        $nilaiPerKriteria = [];
        foreach ($nilai_evaluasi as $ne) {
            $nilaiPerKriteria[$ne['kriteria_id']][] = (float)$ne['nilai'];
        }
        foreach ($kriterias as &$k) {
            $vals = $nilaiPerKriteria[$k['id']] ?? [];
            $k['max'] = !empty($vals) ? max($vals) : 0;
            $k['min'] = !empty($vals) ? min($vals) : 0;
        }
        unset($k);

        // 4. Hitung R, Q1, dan Q2
        foreach ($data_karyawan as &$dk) {
            $dk['R']  = [];
            $dk['Q1'] = 0;
            $dk['Q2'] = 1;             // inisialisasi perkalian untuk WP
            foreach ($kriterias as $k) {
                $field = 'nilai_' . $k['id'];
                $xij   = $dk[$field] ?? 0;

                // normalisasi r_ij
                if ($k['atribut'] === 'benefit') {
                    $rij = $k['max'] > 0 ? ($xij / $k['max']) : 0;
                } else {
                    $rij = $xij > 0 ? ($k['min'] / $xij) : 0;
                }

                $dk['R'][]   = $rij;
                $dk['Q1']   += $rij * $k['bobot_norm'];
                // WP: perkalian r_ij^w_j
                $dk['Q2']   *= pow($rij, $k['bobot_norm']);
            }

            // Rumus WASPAS: Q = 1/2 * Q1 + 1/2 * Q2
            $dk['Q'] = 0.5 * $dk['Q1'] + 0.5 * $dk['Q2'];
        }
        unset($dk);

        return view('waspas/metode_waspas', [
            'title'           => 'SPK Metode WASPAS',
            'kriterias'       => $kriterias,
            'kriteria'        => $kriterias,
            'totalNorm'       => $totalNorm,
            'data_karyawan'   => $data_karyawan,
        ]);
    }

    public function hasilKeputusan()
    {
        // 1. Ambil master data
        $kriterias       = $this->kriteriaModel->findAll();        // [ ['id','kriteria','atribut','bobot_kriteria'], ... ]
        $data_karyawan   = $this->dataKaryawanModel->getAllWithNilai();
        $nilai_evaluasi  = $this->nilaiModel->findAll();            // [ ['karyawan_id','kriteria_id','nilai'], ... ]

        // 2. Hitung Total Bobot & Bobot Ternormalisasi
        $totalNorm = 0;
        $totalBobot = array_sum(array_column($kriterias, 'bobot_kriteria'));
        foreach ($kriterias as &$k) {
            $k['bobot_norm'] = $totalBobot > 0
                ? $k['bobot_kriteria'] / $totalBobot
                : 0;
            $totalNorm += $k['bobot_norm'];
        }
        unset($k);

        // 3. Group nilai_evaluasi per kriteria_id untuk cari max/min
        $nilaiPerKriteria = [];
        foreach ($nilai_evaluasi as $ne) {
            $nilaiPerKriteria[$ne['kriteria_id']][] = (float)$ne['nilai'];
        }
        foreach ($kriterias as &$k) {
            $vals = $nilaiPerKriteria[$k['id']] ?? [];
            $k['max'] = !empty($vals) ? max($vals) : 0;
            $k['min'] = !empty($vals) ? min($vals) : 0;
        }
        unset($k);

        // 4. Hitung R, Q1, dan Q2
        foreach ($data_karyawan as &$dk) {
            $dk['R']  = [];
            $dk['Q1'] = 0;
            $dk['Q2'] = 1;             // inisialisasi perkalian untuk WP
            foreach ($kriterias as $k) {
                $field = 'nilai_' . $k['id'];
                $xij   = $dk[$field] ?? 0;

                // normalisasi r_ij
                if ($k['atribut'] === 'benefit') {
                    $rij = $k['max'] > 0 ? ($xij / $k['max']) : 0;
                } else {
                    $rij = $xij > 0 ? ($k['min'] / $xij) : 0;
                }

                $dk['R'][]   = $rij;
                $dk['Q1']   += $rij * $k['bobot_norm'];
                // WP: perkalian r_ij^w_j
                $dk['Q2']   *= pow($rij, $k['bobot_norm']);
            }

            // Rumus WASPAS: Q = 1/2 * Q1 + 1/2 * Q2
            $dk['Q'] = 0.5 * $dk['Q1'] + 0.5 * $dk['Q2'];
        }
        unset($dk);

        return view('waspas/hasil_keputusan', [
            'title'           => 'Hasil Keputusan',
            'kriterias'       => $kriterias,
            'kriteria'        => $kriterias,
            'totalNorm'       => $totalNorm,
            'data_karyawan'   => $data_karyawan,
        ]);
    }
}
