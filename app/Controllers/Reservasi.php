<?php

namespace App\Controllers;

use App\Models\KamarModel;
use App\Models\ReservasiModel;
use App\Models\TamuModel;

class Reservasi extends BaseController
{
    public function index()
    {
        $reservasiModel = new ReservasiModel();
        $tamuModel      = new TamuModel();
        $kamarModel     = new KamarModel();

        return view('pages/reservasi', [
            'title'     => 'Data Reservasi',
            'reservasi' => $reservasiModel->getWithDetails(),
            'tamuList'  => $tamuModel->orderBy('nama', 'ASC')->findAll(),
            'kamarList' => $kamarModel->orderBy('nomor_kamar', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'kode_reservasi' => 'required|max_length[30]|is_unique[reservasi.kode_reservasi]',
            'tamu_id'        => 'required|is_natural_no_zero',
            'kamar_id'       => 'required|is_natural_no_zero',
            'check_in'       => 'required|valid_date[Y-m-d]',
            'check_out'      => 'required|valid_date[Y-m-d]',
            'status'         => 'required|in_list[Menunggu,Dikonfirmasi,Selesai,Dibatalkan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $checkIn  = (string) $this->request->getPost('check_in');
        $checkOut = (string) $this->request->getPost('check_out');
        if (strtotime($checkOut) <= strtotime($checkIn)) {
            return redirect()->back()->with('error', 'Tanggal Check-out harus lebih besar dari tanggal Check-in.');
        }

        $kamarModel = new KamarModel();
        $kamar      = $kamarModel->find((int) $this->request->getPost('kamar_id'));
        if (! $kamar) {
            return redirect()->back()->with('error', 'Kamar tidak ditemukan.');
        }

        $nights     = (int) round((strtotime($checkOut) - strtotime($checkIn)) / 86400);
        $totalHarga = $nights * (int) $kamar['harga'];

        $reservasiModel = new ReservasiModel();
        $reservasiModel->insert([
            'kode_reservasi' => trim((string) $this->request->getPost('kode_reservasi')),
            'tamu_id'        => (int) $this->request->getPost('tamu_id'),
            'kamar_id'       => (int) $this->request->getPost('kamar_id'),
            'check_in'       => $checkIn,
            'check_out'      => $checkOut,
            'total_harga'    => $totalHarga,
            'status'         => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/reservasi')->with('success', 'Reservasi berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $reservasiModel = new ReservasiModel();
        if (! $reservasiModel->find($id)) {
            return redirect()->to('/reservasi')->with('error', 'Data reservasi tidak ditemukan.');
        }

        $rules = [
            'kode_reservasi' => "required|max_length[30]|is_unique[reservasi.kode_reservasi,id,{$id}]",
            'tamu_id'        => 'required|is_natural_no_zero',
            'kamar_id'       => 'required|is_natural_no_zero',
            'check_in'       => 'required|valid_date[Y-m-d]',
            'check_out'      => 'required|valid_date[Y-m-d]',
            'status'         => 'required|in_list[Menunggu,Dikonfirmasi,Selesai,Dibatalkan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $checkIn  = (string) $this->request->getPost('check_in');
        $checkOut = (string) $this->request->getPost('check_out');
        if (strtotime($checkOut) <= strtotime($checkIn)) {
            return redirect()->back()->with('error', 'Tanggal Check-out harus lebih besar dari tanggal Check-in.');
        }

        $kamarModel = new KamarModel();
        $kamar      = $kamarModel->find((int) $this->request->getPost('kamar_id'));
        if (! $kamar) {
            return redirect()->back()->with('error', 'Kamar tidak ditemukan.');
        }

        $nights     = (int) round((strtotime($checkOut) - strtotime($checkIn)) / 86400);
        $totalHarga = $nights * (int) $kamar['harga'];

        $reservasiModel->update($id, [
            'kode_reservasi' => trim((string) $this->request->getPost('kode_reservasi')),
            'tamu_id'        => (int) $this->request->getPost('tamu_id'),
            'kamar_id'       => (int) $this->request->getPost('kamar_id'),
            'check_in'       => $checkIn,
            'check_out'      => $checkOut,
            'total_harga'    => $totalHarga,
            'status'         => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/reservasi')->with('success', 'Data reservasi berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $reservasiModel = new ReservasiModel();
        if (! $reservasiModel->find($id)) {
            return redirect()->to('/reservasi')->with('error', 'Data reservasi tidak ditemukan.');
        }

        $reservasiModel->delete($id);

        return redirect()->to('/reservasi')->with('success', 'Data reservasi berhasil dihapus.');
    }
}
