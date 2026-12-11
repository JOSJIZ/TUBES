<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::login', ['as' => 'login']);
$routes->post('login', 'Auth::authenticate', ['filter' => 'csrf']);
$routes->get('setup', 'Auth::setup', ['as' => 'setup']);
$routes->post('setup', 'Auth::createFirstAdmin', ['filter' => 'csrf']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Home::index');
    $routes->get('work-orders', 'Home::workOrders');
    $routes->get('progress', 'Home::progress');
    $routes->get('calendar', 'Home::calendar');
    $routes->get('customers', 'Home::customers');
    $routes->get('reports', 'Home::reports');
    $routes->get('settings', 'Home::settings');
    $routes->post('work-orders', 'Home::create', ['filter' => ['auth:admin', 'csrf']]);
    $routes->post('work-orders/(:num)/progress', 'Home::updateProgress/$1', ['filter' => 'csrf']);
    $routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);
});

$routes->group('accounts', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Auth::accounts');
    $routes->post('/', 'Auth::createAccount', ['filter' => 'csrf']);
});
