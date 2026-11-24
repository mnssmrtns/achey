<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// API de objetos (achados e perdidos)
$routes->group('objetos', static function ($routes) {
    $routes->get('/', 'Objetos::index');
    $routes->post('/', 'Objetos::create');
    $routes->get('(:num)', 'Objetos::show/$1');
    $routes->match(['put', 'patch'], '(:num)', 'Objetos::update/$1');
    $routes->patch('(:num)/devolver', 'Objetos::devolver/$1');
    $routes->delete('(:num)', 'Objetos::delete/$1');
});
