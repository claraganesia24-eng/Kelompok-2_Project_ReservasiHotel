<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Login dan Logout
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/logout', 'Auth::logout');

// Protected Routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Home::index');
    $routes->get('/dashboard', 'Home::index');

    // Kamar CRUD
    $routes->get('/kamar', 'Kamar::index');
    $routes->post('/kamar/store', 'Kamar::store');
    $routes->post('/kamar/update/(:num)', 'Kamar::update/$1');
    $routes->post('/kamar/delete/(:num)', 'Kamar::delete/$1');

    // Tamu CRUD
    $routes->get('/tamu', 'Tamu::index');
    $routes->post('/tamu/store', 'Tamu::store');
    $routes->post('/tamu/update/(:num)', 'Tamu::update/$1');
    $routes->post('/tamu/delete/(:num)', 'Tamu::delete/$1');

    // Reservasi CRUD
    $routes->get('/reservasi', 'Reservasi::index');
    $routes->post('/reservasi/store', 'Reservasi::store');
    $routes->post('/reservasi/update/(:num)', 'Reservasi::update/$1');
    $routes->post('/reservasi/delete/(:num)', 'Reservasi::delete/$1');

    // Account Manager CRUD (Admin only)
    $routes->group('account', ['filter' => 'auth:admin'], static function ($routes) {
        $routes->get('/', 'Account::index');
        $routes->post('store', 'Account::store');
        $routes->post('update/(:num)', 'Account::update/$1');
        $routes->post('delete/(:num)', 'Account::delete/$1');
    });
});

$routes->get('/test-db', static function () {
    try {
        $db = \Config\Database::connect();
        $db->initialize();

        return 'Koneksi database berhasil!';
    } catch (\Throwable $e) {
        return 'Koneksi gagal: ' . $e->getMessage();
    }
});
