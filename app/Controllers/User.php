<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        $data = [
            'judul' => 'Data User',
            'users' => $model->findAll()
        ];
        return view('user/data_user', $data);
    }

    public function tambah()
    {
        $data = [
            'judul' => 'Tambah User',
            'action' => base_url('user/simpan'),
            'user' => [],
            'edit' => false
        ];
        return view('user/form_user', $data);
    }

    public function simpan()
    {
        $model = new UserModel();

        $password = $this->request->getPost('password');

        $data = [
            'nama_user'  => $this->request->getPost('nama_user'),
            'username'   => $this->request->getPost('username'),
            'email'      => $this->request->getPost('email'),
            'password'   => password_hash($password, PASSWORD_DEFAULT), // Hash password
            'level_user' => $this->request->getPost('level_user'),
        ];

        $model->insert($data);
        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $model = new UserModel();
        $user = $model->find($id);

        if (!$user) {
            return redirect()->to(base_url('user'))->with('error', 'User tidak ditemukan');
        }

        $data = [
            'judul'  => 'Edit User',
            'user'   => $user,
            'edit'   => true,
            'action' => base_url('user/update/' . $id)
        ];
        return view('user/form_user', $data);
    }

    public function update($id)
    {
        $model = new UserModel();

        $data = [
            'nama_user'  => $this->request->getPost('nama_user'),
            'username'   => $this->request->getPost('username'),
            'email'      => $this->request->getPost('email'),
            'level_user' => $this->request->getPost('level_user'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT); // Hash password baru
        }

        $model->update($id, $data);
        return redirect()->to(base_url('user'))->with('success', 'User berhasil diupdate');
    }

    public function hapus($id = null)
    {
        $model = new UserModel();
        $model->delete($id);
        return redirect()->to('/user')->with('success', 'Data user berhasil dihapus');
    }


    
}
