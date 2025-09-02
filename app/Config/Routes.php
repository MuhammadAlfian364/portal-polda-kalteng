<?php

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */


// Redirect root ke home
$routes->get('/', 'Home::index');

// Frontend
$routes->get('tentang', 'Home::tentang');
$routes->get('galeri', 'Home::galeri');
$routes->get('dokumentasi/(:num)', 'Home::detail_dokumentasi/$1');
$routes->get('kontak', 'Home::kontak');
$routes->post('kontak/kirim', 'Home::kirim_kontak');

// Auth
$routes->get('/login', 'AuthController::login');
$routes->post('/login/authenticate', 'AuthController::authenticate');
$routes->get('/logout', 'AuthController::logout');

// Admin Group (hanya bisa diakses jika login)
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('', 'AdminController::dashboard');

    // Dokumentasi
    $routes->get('dokumentasi', 'AdminController::dokumentasi');
    $routes->get('dokumentasi/form', 'AdminController::form_dokumentasi');
    $routes->get('dokumentasi/form/(:num)', 'AdminController::form_dokumentasi/$1');
    $routes->post('dokumentasi/simpan', 'AdminController::simpan_dokumentasi');
    $routes->get('dokumentasi/hapus/(:num)', 'AdminController::hapus_dokumentasi/$1');

    // Kategori
    $routes->get('kategori', 'AdminController::kategori');
    $routes->post('kategori/simpan', 'AdminController::simpan_kategori');
    $routes->get('kategori/hapus/(:num)', 'AdminController::hapus_kategori/$1');

    // User
    $routes->get('user', 'AdminController::user');
    $routes->post('user/simpan', 'AdminController::simpan_user');
    $routes->get('user/hapus/(:num)', 'AdminController::hapus_user/$1');

    // Pengaturan
    $routes->get('pengaturan', 'AdminController::pengaturan');
    $routes->post('pengaturan/simpan', 'AdminController::simpan_pengaturan');

    // Log
    $routes->get('log', 'AdminController::log');
});

// Jika tidak ada route yang cocok
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}