<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswa;

    public function __construct()
    {
        $this->mahasiswa = new MahasiswaModel();
    }

    private function isLoggedIn()
    {
        if (!session()->get('user')) {
            return redirect()->to('/login')->send();
        }
    }

    public function index()
    {
        $this->isLoggedIn();
        $data['mahasiswa'] = $this->mahasiswa->findAll();
        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        $this->isLoggedIn();
        return view('mahasiswa/create');
    }

    public function store()
    {
        $this->mahasiswa->save([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'jurusan' => $this->request->getPost('jurusan'),
        ]);
        return redirect()->to('/mahasiswa')->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
{
    $this->isLoggedIn();
    $data['mahasiswa'] = $this->mahasiswa->find($id);
    return view('mahasiswa/edit', $data);
}

public function update($id)
{
    $this->mahasiswa->update($id, [
        'nim' => $this->request->getPost('nim'),
        'nama' => $this->request->getPost('nama'),
        'jurusan' => $this->request->getPost('jurusan'),
    ]);
    return redirect()->to('/mahasiswa')->with('success', 'Data berhasil diperbarui');
}

    public function delete($id)
    {
        $this->mahasiswa->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data berhasil dihapus');
    }
}

