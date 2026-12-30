<?php

namespace App\Controllers;

use App\Models\TamuModel;

class Tamu extends BaseController
{
    public function index()
    {
        $tamuModel = new TamuModel();

        return view('pages/tamu', [
            'title' => 'Data Tamu',
            'tamu'  => $tamuModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'       => 'required|max_length[100]',
            'no_telepon' => 'required|max_length[25]',
            'email'      => 'required|valid_email|max_length[100]',
            'alamat'     => 'permit_empty|string',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $tamuModel = new TamuModel();
        $tamuModel->insert([
            'nama'       => trim((string) $this->request->getPost('nama')),
            'no_telepon' => trim((string) $this->request->getPost('no_telepon')),
            'email'      => trim((string) $this->request->getPost('email')),
            'alamat'     => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/tamu')->with('success', 'Data tamu berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $tamuModel = new TamuModel();
        if (! $tamuModel->find($id)) {
            return redirect()->to('/tamu')->with('error', 'Data tamu tidak ditemukan.');
        }

        $rules = [
            'nama'       => 'required|max_length[100]',
            'no_telepon' => 'required|max_length[25]',
            'email'      => 'required|valid_email|max_length[100]',
            'alamat'     => 'permit_empty|string',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $tamuModel->update($id, [
            'nama'       => trim((string) $this->request->getPost('nama')),
            'no_telepon' => trim((string) $this->request->getPost('no_telepon')),
            'email'      => trim((string) $this->request->getPost('email')),
            'alamat'     => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/tamu')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $tamuModel = new TamuModel();
        if (! $tamuModel->find($id)) {
            return redirect()->to('/tamu')->with('error', 'Data tamu tidak ditemukan.');
        }

        try {
            $tamuModel->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/tamu')->with('error', 'Data tamu tidak dapat dihapus karena masih memiliki reservasi.');
        }

        return redirect()->to('/tamu')->with('success', 'Data tamu berhasil dihapus.');
    }
}
