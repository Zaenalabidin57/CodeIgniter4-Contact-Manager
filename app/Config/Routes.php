<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/contacts', 'Contacts::index');
$routes->post('/contacts/create', 'Contacts::create');
