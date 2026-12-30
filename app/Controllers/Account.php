<?php

namespace App\Controllers;

use App\Models\UserModel;

class Account extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        return view('pages/account', [
            'title' => 'Account Manager',
            'users' => $userModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,petugas]',
            'status'   => 'required|in_list[aktif,nonaktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $userModel = new UserModel();
        $userModel->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => (string) $this->request->getPost('role'),
            'status'   => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/account')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $userModel = new UserModel();
        if (! $userModel->find($id)) {
            return redirect()->to('/account')->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $rules = [
            'nama'     => 'required|max_length[100]',
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
            'password' => 'permit_empty|min_length[6]',
            'role'     => 'required|in_list[admin,petugas]',
            'status'   => 'required|in_list[aktif,nonaktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'role'     => (string) $this->request->getPost('role'),
            'status'   => (string) $this->request->getPost('status'),
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);

        return redirect()->to('/account')->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/account')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $userModel = new UserModel();
        if (! $userModel->find($id)) {
            return redirect()->to('/account')->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $userModel->delete($id);

        return redirect()->to('/account')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
