<?php

namespace App\Controllers;

use App\Models\KamarModel;

class Kamar extends BaseController
{
    public function index()
    {
        $kamarModel = new KamarModel();

        return view('pages/kamar', [
            'title' => 'Data Kamar',
            'kamar' => $kamarModel->orderBy('nomor_kamar', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nomor_kamar' => 'required|max_length[20]|is_unique[kamar.nomor_kamar]',
            'tipe_kamar'  => 'required|max_length[50]',
            'harga'       => 'required|is_natural_no_zero',
            'kapasitas'   => 'required|is_natural_no_zero',
            'status'      => 'required|in_list[Tersedia,Terisi,Perawatan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $kamarModel = new KamarModel();
        $kamarModel->insert([
            'nomor_kamar' => trim((string) $this->request->getPost('nomor_kamar')),
            'tipe_kamar'  => trim((string) $this->request->getPost('tipe_kamar')),
            'harga'       => (int) $this->request->getPost('harga'),
            'kapasitas'   => (int) $this->request->getPost('kapasitas'),
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/kamar')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $kamarModel = new KamarModel();
        if (! $kamarModel->find($id)) {
            return redirect()->to('/kamar')->with('error', 'Data kamar tidak ditemukan.');
        }

        $rules = [
            'nomor_kamar' => "required|max_length[20]|is_unique[kamar.nomor_kamar,id,{$id}]",
            'tipe_kamar'  => 'required|max_length[50]',
            'harga'       => 'required|is_natural_no_zero',
            'kapasitas'   => 'required|is_natural_no_zero',
            'status'      => 'required|in_list[Tersedia,Terisi,Perawatan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $kamarModel->update($id, [
            'nomor_kamar' => trim((string) $this->request->getPost('nomor_kamar')),
            'tipe_kamar'  => trim((string) $this->request->getPost('tipe_kamar')),
            'harga'       => (int) $this->request->getPost('harga'),
            'kapasitas'   => (int) $this->request->getPost('kapasitas'),
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/kamar')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $kamarModel = new KamarModel();
        if (! $kamarModel->find($id)) {
            return redirect()->to('/kamar')->with('error', 'Data kamar tidak ditemukan.');
        }

        try {
            $kamarModel->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/kamar')->with('error', 'Kamar tidak dapat dihapus karena masih terkait dengan data reservasi.');
        }

        return redirect()->to('/kamar')->with('success', 'Data kamar berhasil dihapus.');
    }
}
