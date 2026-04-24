<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ── Public Routes ────────────────────────────────────────────────────────────
$routes->get('/',            'Auth::index');
$routes->get('login',        'Auth::index');
$routes->post('login',       'Auth::index');
$routes->get('logout',       'Auth::logout');
$routes->get('register',     'Auth::register');
$routes->post('register',    'Auth::registration');
$routes->get('unauthorized', 'Auth::unauthorized');

// ── Staff Routes (filter: ['auth', 'student']) ───────────────────────────────
$routes->group('', ['filter' => ['auth', 'student']], function ($routes) {
    $routes->get('staff/dashboard', 'StaffController::dashboard');
});

// ── Profile Routes (filter: ['auth']) ────────────────────────────────────────
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('profile',         'ProfileController::show');
    $routes->get('profile/edit',    'ProfileController::edit');
    $routes->post('profile/update', 'ProfileController::update');
});

// ── Manager Routes (filter: ['auth', 'teacher']) ─────────────────────────────
$routes->group('', ['filter' => ['auth', 'teacher']], function ($routes) {
    $routes->get('dashboard', 'Home::index');

    // Products CRUD
    $routes->get('products',                          'ProductController::index');
    $routes->get('products/create',                   'ProductController::create');
    $routes->post('products/store',                   'ProductController::store');
    $routes->get('products/show/(:num)',              'ProductController::show/$1');
    $routes->get('products/edit/(:num)',              'ProductController::edit/$1');
    $routes->post('products/update/(:num)',           'ProductController::update/$1');
    $routes->post('products/delete/(:num)',           'ProductController::delete/$1');

    // Variant sub-routes
    $routes->post('products/(:num)/variants/store',  'ProductController::storeVariant/$1');
    $routes->post('products/variants/delete/(:num)', 'ProductController::deleteVariant/$1');

    // Sales
    $routes->get('sales',         'SaleController::index');
    $routes->get('sales/create',  'SaleController::create');
    $routes->post('sales/store',  'SaleController::store');

    // Returns
    $routes->get('returns',        'ReturnController::index');
    $routes->get('returns/create', 'ReturnController::create');
    $routes->post('returns/store', 'ReturnController::store');
});

// ── SuperAdmin Routes (filter: ['auth', 'admin']) ────────────────────────────
$routes->group('admin', ['filter' => ['auth', 'admin']], function ($routes) {
    // Roles CRUD
    $routes->get('roles',                     'Admin\\RoleController::index');
    $routes->get('roles/create',              'Admin\\RoleController::create');
    $routes->post('roles/store',              'Admin\\RoleController::store');
    $routes->get('roles/edit/(:num)',         'Admin\\RoleController::edit/$1');
    $routes->post('roles/update/(:num)',      'Admin\\RoleController::update/$1');
    $routes->get('roles/delete/(:num)',       'Admin\\RoleController::delete/$1');

    // Users management
    $routes->get('users',                          'Admin\\UserAdminController::index');
    $routes->post('users/assign-role/(:num)',       'Admin\\UserAdminController::assignRole/$1');
    $routes->post('users/toggle-status/(:num)',     'Admin\\UserAdminController::toggleStatus/$1');
});

// ── API Routes ────────────────────────────────────────────────────────────────
$routes->post('api/v1/auth/token', 'Api\\AuthController::token');

$routes->group('api/v1', ['filter' => 'apiAuth'], function ($routes) {
    // Product feed
    $routes->get('products',           'Api\\ProductController::index');
    $routes->get('products/(:num)',    'Api\\ProductController::show/$1');
    $routes->post('products',          'Api\\ProductController::create');
    $routes->put('products/(:num)',    'Api\\ProductController::update/$1');
    $routes->delete('products/(:num)', 'Api\\ProductController::delete/$1');
});
