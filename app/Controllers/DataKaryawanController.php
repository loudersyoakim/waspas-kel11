<?php

namespace App\Controllers;


use App\Models\DataKaryawanModel;
use App\Models\KriteriaBobotModel;
use App\Models\NilaiEvaluasiModel;

class DataKaryawanController extends BaseController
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

    public function index()
    {
        $kriterias       = $this->kriteriaModel->findAll();
        $jumlah_kriteria = count($kriterias);
        $data_karyawan   = $this->dataKaryawanModel->getAllWithNilai();

        $data = [
            'title'           => 'Data Karyawan',
            'kriterias'       => $kriterias,
            'jumlah_kriteria' => $jumlah_kriteria,
            'data_karyawan'   => $data_karyawan,
        ];

        return view('waspas/data_karyawan/index', $data);
    }


    public function tambah()
    {
        $kriterias       = $this->kriteriaModel->findAll();
        $jumlah_kriteria = count($kriterias);
        $data_karyawan   = $this->dataKaryawanModel->getAllWithNilai();

        $data = [
            'title'           => 'Nilai Evaluasi Karyawan',
            'kriterias'       => $kriterias,
            'jumlah_kriteria' => $jumlah_kriteria,
            'data_karyawan'   => $data_karyawan,
        ];

        return view('waspas/data_karyawan/tambah', $data);
    }

    public function simpan()
    {
        $kriterias = $this->kriteriaModel->findAll();

        $rules = ['nama' => 'required'];
        foreach ($kriterias as $k) {
            $rules['nilai_' . $k['id']] = 'permit_empty|numeric';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // 2) Simpan data_karyawan
        $this->dataKaryawanModel->insert([
            'nama'       => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $karyawanId = $this->dataKaryawanModel->insertID();

        // 3) Simpan nilai per kriteria (pivot)
        foreach ($kriterias as $k) {
            $nilaiInput = $this->request->getPost('nilai_' . $k['id']);
            $this->nilaiModel->insert([
                'karyawan_id' => $karyawanId,
                'kriteria_id' => $k['id'],
                'nilai'       => ($nilaiInput !== '' ? $nilaiInput : 0),
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/waspas/data_karyawan')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $karyawan   = $this->dataKaryawanModel->find($id);
        if (! $karyawan) {
            return redirect()->to('/waspas/data_karyawan')
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        $kriterias = $this->kriteriaModel->findAll();

        // Ambil nilai existing per kriteria
        $nilaiAll = [];
        foreach ($kriterias as $k) {
            $row = $this->nilaiModel
                ->where('karyawan_id', $id)
                ->where('kriteria_id', $k['id'])
                ->first();
            $nilaiAll[$k['id']] = $row['nilai'] ?? 0;
        }

        return view('waspas/data_karyawan/edit', [
            'title'      => 'Edit Data Karyawan',
            'karyawan'   => $karyawan,
            'kriterias'  => $kriterias,
            'nilaiAll'   => $nilaiAll,
        ]);
    }

    public function update($id)
    {
        $karyawan   = $this->dataKaryawanModel->find($id);
        if (! $karyawan) {
            return redirect()->to('/waspas/data_karyawan')
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        $kriterias = $this->kriteriaModel->findAll();

        // Validasi
        $rules = ['nama' => 'required'];
        foreach ($kriterias as $k) {
            $rules['nilai_' . $k['id']] = 'permit_empty|numeric';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Update nama
        $this->dataKaryawanModel->update($id, [
            'nama'       => $this->request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Update pivot nilai: hapus dulu semua, lalu re-insert
        $this->nilaiModel->where('karyawan_id', $id)->delete();
        foreach ($kriterias as $k) {
            $nilaiInput = $this->request->getPost('nilai_' . $k['id']);
            $this->nilaiModel->insert([
                'karyawan_id' => $id,
                'kriteria_id' => $k['id'],
                'nilai'       => ($nilaiInput !== '' ? $nilaiInput : 0),
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/waspas/data_karyawan')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Hapus nilai_evaluasi dulu
        $this->nilaiModel->where('karyawan_id', $id)->delete();
        // Hapus karyawan
        $this->dataKaryawanModel->delete($id);

        return redirect()->to('/waspas/data_karyawan')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }
}
