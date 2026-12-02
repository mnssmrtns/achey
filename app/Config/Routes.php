<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Objetos::index');                        // RF02 listagem (+ busca/filtro)
$routes->get('cadastrar', 'Objetos::novo');                 // formulário de cadastro
$routes->post('cadastrar', 'Objetos::salvar');              // RF01 cadastro
$routes->get('objeto/foto/(:num)', 'Objetos::foto/$1');     // fotos dos objetos
$routes->get('objeto/(:num)', 'Objetos::detalhes/$1');      // visualização individual
$routes->get('objeto/(:num)/editar', 'Objetos::editar/$1'); // formulário de edição
$routes->post('objeto/(:num)/editar', 'Objetos::atualizar/$1'); // RF03 edição
$routes->post('objeto/(:num)/devolver', 'Objetos::devolver/$1');
$routes->post('objeto/(:num)/reverter-devolucao', 'Objetos::reverterDevolucao/$1');
$routes->post('objeto/(:num)/excluir', 'Objetos::excluir/$1');  // RF04 exclusão
