<?php

namespace App\Controllers;

class Beranda extends BaseController
{
    public function index()
    {
        return view('layout/beranda');
    }

    public function berandaPemilik()
{
    $session = session();
    if (!$session->get('logged_in') || $session->get('level_user') !== 'Pemilik') {
        return redirect()->to('/login');
    }

    return view('layout/beranda_pemilik'); // Pastikan file view-nya ada
}

}
