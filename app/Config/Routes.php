<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

// === ROUTE PUBLIC ===
$routes->get('/', 'CvController::index');
