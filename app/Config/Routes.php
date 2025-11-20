<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Contacts::index');
$routes->get('/contacts', 'Contacts::index');
$routes->post('/contacts/create', 'Contacts::create');
$routes->get('/contacts/edit/(:num)', 'Contacts::edit/$1');
$routes->post('/contacts/update', 'Contacts::update');
$routes->post('/contacts/search', 'Contacts::search');
$routes->post('/contacts/delete/(:num)', 'Contacts::delete/$1');
$routes->get('/contacts/export', 'Contacts::export');
$routes->post('/contacts/import', 'Contacts::import');
