<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// PUBLIC ROUTES
// ==========================================

$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');


// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Home
    $routes->get('/', 'Home::index');

    // User Management
    $routes->get('users/create', function () {
        return view('users/create');
    }, ['filter' => 'superadmin']);

    $routes->post('users/create', 'UserController::create', ['filter' => 'superadmin']);

    // User Management
    $routes->get('users', 'UserController::index', ['filter' => 'superadmin']);
    $routes->get('users/edit/(:num)', 'UserController::edit/$1', ['filter' => 'superadmin']);
    $routes->post('users/update/(:num)', 'UserController::update/$1', ['filter' => 'superadmin']);

    $routes->get('change-password', 'AuthController::changePassword');
    $routes->post('change-password', 'AuthController::updatePassword');

    // Logout
    $routes->get('logout', 'AuthController::logout');
});
