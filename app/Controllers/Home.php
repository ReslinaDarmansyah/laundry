<?php namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('company_profile');
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function harga()
{
    return view('daftar_harga');
}

public function cekStatus()
{
    return view('cek_status/form');
}

public function hasilStatus()
{
    return view('cek_status/hasil');
}


}
