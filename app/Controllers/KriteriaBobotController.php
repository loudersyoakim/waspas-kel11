<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\KriteriaBobotModel;


class KriteriaBobotController extends BaseController
{
    // protected $kategoriModel;

    public function __construct() {}

    // Method untuk dashboard
    public function index()
    {
        $model = new KriteriaBobotModel();
        $data = [
            'title' => 'Daftar Kriteria',
            'kriteria' => $model->findAll()
        ];

        return view('waspas/kriteria_bobot/index', $data);
    }

    public function tambah()
    {

        return view('waspas/kriteria_bobot/tambah', [
            'title' => 'Tambah Kriteria'
        ]);
    }

    // public function simpan()
    // {
    //     $validationRules = [
    //         'kriteria' => [
    //             'rules' => 'required',
    //             'errors' => ['required' => 'Nama kriteria wajib diisi.']
    //         ],
    //         'bobot_kriteria' => [
    //             'rules' => 'required|numeric',
    //             'errors' => [
    //                 'required' => 'Bobot kriteria wajib diisi.',
    //                 'numeric' => 'Bobot harus berupa angka.'
    //             ]
    //         ]
    //     ];

    //     if (!$this->validate($validationRules)) {
    //         return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    //     }

    //     $model = new KriteriaBobotModel();
    //     $model->save([
    //         'kriteria' => $this->request->getPost('kriteria'),
    //         'bobot_kriteria' => $this->request->getPost('bobot_kriteria'),
    //         'created_at' => date('Y-m-d H:i:s'),
    //         'updated_at' => date('Y-m-d H:i:s')
    //     ]);

    //     return redirect()->to('/waspas/kriteria_bobot')->with('success', 'Kriteria berhasil ditambahkan!');
    // }

    public function simpan()
    {
        $validationRules = [
            'kriteria' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama kriteria wajib diisi.']
            ],
            'bobot_kriteria' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Bobot kriteria wajib diisi.',
                    'numeric' => 'Bobot harus berupa angka.'
                ]
            ],
            'atribut' => [
                'rules' => 'required|in_list[benefit,cost]',
                'errors' => [
                    'required' => 'Atribut kriteria wajib dipilih.',
                    'in_list' => 'Atribut harus benefit atau cost.'
                ]
            ]
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new KriteriaBobotModel();
        $model->save([
            'kriteria' => $this->request->getPost('kriteria'),
            'bobot_kriteria' => $this->request->getPost('bobot_kriteria'),
            'atribut' => $this->request->getPost('atribut'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/waspas/kriteria_bobot')->with('success', 'Kriteria berhasil ditambahkan!');
    }


    public function edit($id)
    {
        $model = new KriteriaBobotModel();
        $kriteria = $model->find($id);

        if (!$kriteria) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('waspas/kriteria_bobot/edit', [
            'title' => 'Edit Kriteria',
            'kriteria' => $kriteria
        ]);
    }

    // public function update($id)
    // {
    //     $model = new KriteriaBobotModel();
    //     $kriteria = $model->find($id);

    //     if (!$kriteria) {
    //         return redirect()->to('/waspas/kriteria_bobot')->with('error', 'Data tidak ditemukan.');
    //     }

    //     $validationRules = [
    //         'kriteria' => 'required',
    //         'bobot_kriteria' => 'required|numeric'
    //     ];

    //     if (!$this->validate($validationRules)) {
    //         return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    //     }

    //     $data = [
    //         'kriteria' => $this->request->getPost('kriteria'),
    //         'bobot_kriteria' => $this->request->getPost('bobot_kriteria'),
    //         'updated_at' => date('Y-m-d H:i:s')
    //     ];

    //     $model->update($id, $data);

    //     return redirect()->to('/waspas/kriteria_bobot')->with('success', 'Kriteria berhasil diperbarui!');
    // }

    public function update($id)
    {
        $model = new KriteriaBobotModel();
        $kriteria = $model->find($id);

        if (!$kriteria) {
            return redirect()->to('/waspas/kriteria_bobot')->with('error', 'Data tidak ditemukan.');
        }

        $validationRules = [
            'kriteria' => 'required',
            'bobot_kriteria' => 'required|numeric',
            'atribut' => 'required|in_list[benefit,cost]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kriteria' => $this->request->getPost('kriteria'),
            'bobot_kriteria' => $this->request->getPost('bobot_kriteria'),
            'atribut' => $this->request->getPost('atribut'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $model->update($id, $data);

        return redirect()->to('/waspas/kriteria_bobot')->with('success', 'Kriteria berhasil diperbarui!');
    }


    public function delete($id)
    {
        $model = new KriteriaBobotModel();
        $model->delete($id);

        return redirect()->to('/waspas/kriteria_bobot')->with('success', 'Kriteria berhasil dihapus!');
    }
}
