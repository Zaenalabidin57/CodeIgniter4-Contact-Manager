<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/contacts', 'Contacts::index');
$routes->post('/contacts/create', 'Contacts::create');
$routes->post('/contacts/search', 'Contacts::search');
$routes->delete('/contacts/delete/(:num)', 'Contacts::delete/$1');
