<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('', function ($routes) {
    // Routes untuk halaman utama dan public
    $routes->get('/', 'AuthController::login');
    $routes->get('/login', 'AuthController::login');
});

$routes->group('auth', function ($routes) {
    // Routes untuk otentikasi
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('logout', 'AuthController::logout');
});

$routes->group('waspas', ['filter' => 'auth'], function ($routes) {
    $routes->get('beranda', 'WaspasController::beranda');

    // =============================================================
    $routes->get('kriteria_bobot', 'KriteriaBobotController::index');
    $routes->get('kriteria_bobot/tambah', 'KriteriaBobotController::tambah');
    $routes->post('kriteria_bobot/simpan', 'KriteriaBobotController::simpan');
    $routes->get('kriteria_bobot/edit/(:num)', 'KriteriaBobotController::edit/$1');
    $routes->post('kriteria_bobot/update/(:num)', 'KriteriaBobotController::update/$1');
    $routes->post('kriteria_bobot/delete/(:num)', 'KriteriaBobotController::delete/$1');
    // =============================================================

    // =============================================================
    $routes->get('data_karyawan', 'DataKaryawanController::index');
    $routes->get('data_karyawan/tambah', 'DataKaryawanController::tambah');
    $routes->post('data_karyawan/simpan', 'DataKaryawanController::simpan');
    $routes->get('data_karyawan/edit/(:num)', 'DataKaryawanController::edit/$1');
    $routes->post('data_karyawan/update/(:num)', 'DataKaryawanController::update/$1');
    $routes->post('data_karyawan/delete/(:num)', 'DataKaryawanController::delete/$1');
    // =============================================================

    // =============================================================
    $routes->get('metode_waspas', 'WaspasController::metodeWaspas');

    // =============================================================

    // =============================================================
    $routes->get('hasil_keputusan', 'WaspasController::hasilKeputusan');
    // =============================================================


});
