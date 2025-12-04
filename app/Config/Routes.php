<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/files/upload', 'DocumentController::uploadForm');
$routes->post('/files/upload/upload', 'DocumentController::upload');
$routes->get('/files/table', 'DocumentController::tableView');
$routes->post('/files/delete', 'DocumentController::delete');
$routes->get('/files/view/(\d+)', 'DocumentController::view/$1');
$routes->post('/files/save', 'DocumentController::save');
$routes->post('/files/download', 'DocumentController::export');
