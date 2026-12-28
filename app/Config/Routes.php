<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===============================
// HOME
// ===============================
$routes->get('/', 'Home::index');

// ===============================
// AUTH USER
// ===============================
$routes->get('/login', 'Auth::login');
$routes->post('/loginPost', 'Auth::loginPost');

$routes->get('/register', 'Auth::register');
$routes->post('/registerPost', 'Auth::registerPost');

$routes->get('/logout', 'Auth::logout');

// ===============================
// ADMIN LANDING & AUTH
// ===============================

// Landing Page Admin (BARU)
$routes->get('/admin', 'AdminAuth::index');

// Login Admin
$routes->get('/admin/login', 'AdminAuth::login');
$routes->post('/admin/loginPost', 'AdminAuth::loginPost');

// Logout Admin
$routes->get('/admin/logout', 'AdminAuth::logout');

// ===============================
// USER
// ===============================
$routes->get('/beranda', 'Beranda::index');

// ===============================
// BOOKING
// ===============================
$routes->get('/booking', 'Booking::index');
$routes->post('/booking/store', 'Booking::store');

// ===============================
// STATUS BOOKING
// ===============================
$routes->get('/status-booking', 'StatusBooking::index');
$routes->get('/status-booking/batal/(:num)', 'StatusBooking::batal/$1');

// ===============================
// RIWAYAT
// ===============================
$routes->get('/riwayat', 'Riwayat::index');

// ===============================
// ADMIN DASHBOARD
// ===============================
$routes->get('/admin/dashboard', 'Admin\Dashboard::index');

$routes->get('/admin/konfirmasi/(:num)', 'Admin\Dashboard::konfirmasi/$1');

$routes->get('/admin/hapus-booking/(:num)', 'Admin\Dashboard::hapusBooking/$1');

$routes->post('/admin/tolak/(:num)', 'Admin\Dashboard::tolak/$1');

$routes->post('/admin/update-status/(:num)', 'Admin\Dashboard::updateStatus/$1');

// ===============================
// ADMIN LAPORAN
// ===============================
$routes->get('/admin/laporan', 'Admin\Laporan::index');

// ===============================
// ADMIN JADWAL
// ===============================
$routes->get('/admin/jadwal', 'Admin\Jadwal::index');
$routes->post('/admin/jadwal/tambah', 'Admin\Jadwal::tambah');
$routes->get('/admin/jadwal/hapus/(:num)', 'Admin\Jadwal::hapus/$1');

// ===============================
// ADMIN SERVIS
// ===============================
$routes->get('/admin/servis', 'Admin\Servis::index');
$routes->post('/admin/servis/tambah', 'Admin\Servis::tambah');
$routes->get('/admin/servis/hapus/(:num)', 'Admin\Servis::hapus/$1');

// ===============================
// ADMIN PROFIL BENGKEL
// ===============================
$routes->get('/admin/profil', 'Admin\Profil::index');
$routes->post('/admin/profil/update', 'Admin\Profil::update');

// ===============================
// HALAMAN UMUM
// ===============================
$routes->get('/tentang', 'Home::tentang');
$routes->get('/blog', 'Home::blog');
$routes->get('/kontak', 'Home::kontak');

$routes->post('/kontak/kirim', 'Home::kirimPesan');

$routes->post('/home/simpanPenilaian', 'Home::simpanPenilaian');

