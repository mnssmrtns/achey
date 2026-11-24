<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// API de objetos (achados e perdidos)
$routes->group('objetos', static function ($routes) {
    $routes->get('/', 'ObjetoController::index');
    $routes->post('/', 'ObjetoController::create');
    $routes->get('(:num)', 'ObjetoController::show/$1');
    $routes->match(['put', 'patch'], '(:num)', 'ObjetoController::update/$1');
    $routes->patch('(:num)/devolver', 'ObjetoController::devolver/$1');
    $routes->delete('(:num)', 'ObjetoController::delete/$1');
});
