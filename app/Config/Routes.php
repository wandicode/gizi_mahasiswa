<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('login', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::prosesRegister');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register', 'Auth::prosesRegister');
$routes->post('auth/check-nim', 'Auth::checkNim');

// LOGOUT
$routes->get('logout', 'Auth::logout');
$routes->get('keluar', 'Auth::logout');
$routes->get('auth/logout', 'Auth::logout');

$routes->get('/', 'Dashboard::index');
$routes->match(['get', 'post'], 'profil', 'Profil::index');
$routes->match(['get', 'post'], 'makanan', 'Makanan::index');

// untuk menghapus catatan log makanan harian
$routes->get('makanan/hapus/(:num)', 'Makanan\HapusLogMakanan::index/$1');

// untuk menampilkan riwayat harian
$routes->get('riwayat-harian', 'RiwayatHarian::index');
$routes->get('riwayat-harian/hapus/(:any)', 'RiwayatHarian::hapus/$1');

// untuk menambahkan makanan baru
$routes->post('makanan/tambah', 'Makanan\TambahMakanan::index');

// untuk menambahkan satu makanan langsung ke catatan hari ini (tombol Tambahkan)
$routes->post('makanan/tambah-log/(:num)', 'Makanan\TambahLog::index/$1');

// untuk mengupdate dan menghapus makanan buatan user (dipisah ke folder app/Controllers/Makanan)
$routes->post('makanan/update/(:num)', 'Makanan\UpdateMakanan::index/$1');
$routes->post('makanan/hapus/(:num)', 'Makanan\HapusMakanan::index/$1');