<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/api/status', 'Api::status');
$routes->get('testdb', 'TestDb::index');


