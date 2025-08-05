<?php

namespace App\Controllers;
use App\Models\UserModel;

class ResetPassword extends BaseController
{
    public function lupa()
    {
        return view('lupa_password');
    }

    public function kirimLink()
    {
        $emailInput = $this->request->getPost('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $emailInput)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan.');
        }

        $token = bin2hex(random_bytes(32));
        $userModel->update($user['id_user'], ['reset_token' => $token]);

        $link = base_url("reset-password/form/$token");

        $emailService = \Config\Services::email();
        $emailService->setTo($emailInput);
        $emailService->setFrom('mrjefflaundry@gmail.com', 'Mr Jeff Laundry');
        $emailService->setSubject("Reset Password");
        $emailService->setMessage("Klik link berikut untuk reset password Anda:<br><br><a href='$link'>$link</a>");
        $emailService->setMailType('html');

        if ($emailService->send()) {
            return redirect()->to('/login')->with('success', 'Link reset password telah dikirim ke email Anda.');
        } else {
            return redirect()->back()->with('error', 'Gagal mengirim email.');
        }
    }

    public function form($token = null)
    {
        if (!$token) {
            return redirect()->to('/login')->with('error', 'Token tidak tersedia.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Token tidak valid.');
        }

        return view('reset_password', ['token' => $token]);
    }

    public function updatePassword()
{
    $token = $this->request->getPost('token');
    $password = $this->request->getPost('new_password');
    $confirmPassword = $this->request->getPost('confirm_password');

    // Validasi konfirmasi password
    if ($password !== $confirmPassword) {
        return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
    }

    $userModel = new UserModel();
    $user = $userModel->where('reset_token', $token)->first();

    if (!$user) {
        return redirect()->to('/login')->with('error', 'Token tidak valid.');
    }

    // ✅ Simpan password dalam bentuk hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $userModel->update($user['id_user'], [
        'password' => $hashedPassword,
        'reset_token' => null
    ]);

    return redirect()->to('/login')->with('success', 'Password berhasil diubah. Silakan login kembali.');
}
}
