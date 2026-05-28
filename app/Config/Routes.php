<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- ROUTE PUBLIK ---
$routes->get('/', 'TraceabilityController::index');
$routes->get('trace/(:any)', 'TraceController::index/$1');

// --- ROUTE AUTENTIKASI ---
$routes->get('login', 'AuthController::login');
$routes->post('login/proses', 'AuthController::prosesLogin');
$routes->get('logout', 'AuthController::logout');

// --- ROUTE TERPROTEKSI ---
$routes->group('dashboard', ['filter' => 'auth'], function($routes) {
    
    $routes->get('/', 'DashboardController::index');

    // Grouping Admin
    $routes->group('admin', ['filter' => 'role:admin'], function($routes) {
        $routes->get('users', 'AdminController::index');
    });

    // Grouping Supplier
    $routes->group('supplier', ['filter' => 'role:supplier,admin'], function($routes) {
        $routes->get('/', 'SupplierController::index');
        $routes->get('create', 'SupplierController::create');
        $routes->post('store', 'SupplierController::store');
        $routes->get('edit/(:num)', 'SupplierController::edit/$1');
        $routes->post('update/(:num)', 'SupplierController::update/$1');
        $routes->get('delete/(:num)', 'SupplierController::delete/$1');
    });

    // Grouping Pengolah / Pabrik
    $routes->group('pengolah', ['filter' => 'role:pengolah,admin'], function($routes) {
        $routes->get('/', 'PengolahController::index');
        $routes->get('create', 'PengolahController::create');
        $routes->post('store', 'PengolahController::store');
        $routes->get('edit/(:num)', 'PengolahController::edit/$1');
        $routes->post('update/(:num)', 'PengolahController::update/$1');
        $routes->get('delete/(:num)', 'PengolahController::delete/$1');
    });

    // Grouping Distributor (Rapi & Benar)
    $routes->group('distributor', ['filter' => 'role:distributor,admin'], function($routes) {
        $routes->get('/', 'DistributorController::index');
        $routes->get('create', 'DistributorController::create');
        $routes->post('store', 'DistributorController::store');
        $routes->get('edit/(:num)', 'DistributorController::edit/$1');
        $routes->post('update/(:num)', 'DistributorController::update/$1');
        $routes->get('delete/(:num)', 'DistributorController::delete/$1');
        $routes->post('updateStatus/(:num)', 'DistributorController::updateStatus/$1');
    });
});