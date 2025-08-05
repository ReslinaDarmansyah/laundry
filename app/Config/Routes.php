<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------------------
// 🔓 ROUTE PUBLIK
// ---------------------

// Halaman utama (company profile, dll)
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Home::tentang');
$routes->get('daftar-harga', 'Home::harga');
$routes->get('cek-status', 'Home::cekStatus');
$routes->post('cekstatus/cari', 'CekStatus::cari');
$routes->post('hasil-status', 'Home::hasilStatus');

// Login & Logout
$routes->get('/login', 'Login::index');
$routes->post('/login/proses', 'Login::proses');
$routes->get('/logout', 'Login::logout');

// Reset Password
$routes->get('lupa-password', 'ResetPassword::lupa');
$routes->post('reset-password/kirim-link', 'ResetPassword::kirimLink');
$routes->get('reset-password/form/(:any)', 'ResetPassword::form/$1');
$routes->post('reset-password/update', 'ResetPassword::updatePassword');

// ---------------------
// 🔐 ROUTE DILINDUNGI LOGIN (auth filter)
// ---------------------

$routes->group('', ['filter' => 'auth'], function($routes) {

    // Beranda (setelah login)
    $routes->get('beranda', 'Beranda::index');
    $routes->get('beranda-pemilik', 'Beranda::berandaPemilik');


    // ----------------- Data Master -----------------
    // Pelanggan
    $routes->get('pelanggan', 'Pelanggan::index');
    $routes->get('pelanggan/data', 'Pelanggan::data'); 
    $routes->get('pelanggan/form', 'Pelanggan::form');
    $routes->post('pelanggan/simpan', 'Pelanggan::simpan');
    $routes->get('pelanggan/edit/(:any)', 'Pelanggan::edit/$1');
    $routes->post('pelanggan/update/(:segment)', 'Pelanggan::update/$1');
    $routes->get('pelanggan/hapus/(:any)', 'Pelanggan::hapus/$1');
    $routes->post('pelanggan/cekNota', 'Pelanggan::cekNota');

    // User
    $routes->get('user', 'User::index');
    $routes->get('user/tambah', 'User::tambah');
    $routes->post('user/simpan', 'User::simpan');
    $routes->get('user/edit/(:segment)', 'User::edit/$1');
    $routes->post('user/update/(:segment)', 'User::update/$1');
    $routes->get('user/hapus/(:any)', 'User::hapus/$1');

    // Jenis Laundry
    $routes->get('jenis-laundry', 'JenisLaundry::index');
    $routes->get('jenis-laundry/tambah', 'JenisLaundry::tambah');
    $routes->post('jenis-laundry/simpan', 'JenisLaundry::simpan');
    $routes->get('jenis-laundry/edit/(:segment)', 'JenisLaundry::edit/$1');
    $routes->post('jenis-laundry/update', 'JenisLaundry::update');
    $routes->get('jenis-laundry/hapus/(:segment)', 'JenisLaundry::hapus/$1');

    // ----------------- Transaksi -----------------
    $routes->get('pencucian', 'Pencucian::index');
    $routes->post('pencucian/store', 'Pencucian::store');
    $routes->post('pencucian/simpan', 'Pencucian::simpan');
    $routes->get('pencucian/edit/(:segment)', 'Pencucian::edit/$1');
    $routes->post('pencucian/update/(:segment)', 'Pencucian::update/$1');
    $routes->get('pencucian/delete/(:segment)', 'Pencucian::hapus/$1');
    $routes->get('pencucian/cetakNota/(:segment)', 'Pencucian::cetakNota/$1');

    // ----------------- Pengeluaran -----------------
    $routes->get('pengeluaran', 'Pengeluaran::index');
    $routes->post('pengeluaran/simpan', 'Pengeluaran::simpan');
    $routes->get('pengeluaran/edit/(:segment)', 'Pengeluaran::edit/$1');
    $routes->post('pengeluaran/update', 'Pengeluaran::update');
    $routes->get('pengeluaran/hapus/(:segment)', 'Pengeluaran::hapus/$1');

    // ----------------- Laporan -----------------
    $routes->get('pelanggan/laporan', 'Pelanggan::laporan');
    $routes->get('laporan/user', 'Laporan::laporanUser');
    $routes->get('laporan/jenis_laundry', 'Laporan::laporanJenisLaundry');
    
    $routes->get('laporan/tampilan_laporan', 'Laporan::formPengeluaran');
    $routes->post('laporan/laporan_pengeluaran_bulan', 'Laporan::pengeluaranBulan');
    $routes->post('laporan/laporan_pengeluaran_tahun', 'Laporan::pengeluaranTahun');

    $routes->get('laporan/tampilan_laporan_pencucian', 'Laporan::tampilanLaporanPencucian');
    $routes->post('laporan/laporan_pencucian_tanggal', 'Laporan::pencucianTanggal');
    $routes->post('laporan/laporan_pencucian_bulan', 'Laporan::pencucianBulan');
    $routes->post('laporan/laporan_pencucian_tahun', 'Laporan::pencucianTahun');
});
