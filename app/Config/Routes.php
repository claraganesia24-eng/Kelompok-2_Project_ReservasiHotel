<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// Dashboard
$routes->get('/dashboard', 'Home::index');
$routes->get('/kamar', 'Kamar::index');
$routes->get('/tamu', 'Tamu::index');
$routes->get('/reservasi', 'Reservasi::index');
$routes->get('/account', 'Account::index');

// Login dan Logout
$routes->get('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

$routes->get('/test-db', static function () {
    try {
        $db = \Config\Database::connect();
        $db->initialize();

        return 'Koneksi database berhasil!';
    } catch (\Throwable $e) {
        return 'Koneksi gagal: ' . $e->getMessage();
    }
});