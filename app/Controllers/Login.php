<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        return view('layout/login_view');
    }

    public function proses()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user) {
            // Cek password hash
            if (password_verify($password, $user['password'])) {
                // Login berhasil, set session
                $session = session();
                $session->set([
                    'id_user'    => $user['id_user'],
                    'nama_user'  => $user['nama_user'],
                    'username'   => $user['username'],
                    'level_user' => $user['level_user'],
                    'logged_in'  => true
                ]);

                // Redirect sesuai level
                if ($user['level_user'] === 'Admin') {
                    return redirect()->to(base_url('beranda'));
                } elseif ($user['level_user'] === 'Pemilik') {
                    return redirect()->to(base_url('beranda-pemilik'));
                }
                

            } else {
                // Password salah
                session()->setFlashdata('error', 'Password salah.');
                return redirect()->to(base_url('login'));
            }
        } else {
            // Username tidak ditemukan
            session()->setFlashdata('error', 'Username tidak ditemukan.');
            return redirect()->to(base_url('login'));
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
