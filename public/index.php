<?php
/**
 * Front controller
 * PHP version 7.0
 */

/**
 * Composer
 */
require dirname(__DIR__) . '/vendor/autoload.php';

/**
 * Error and Exception handling
 */
error_reporting(E_ALL);
set_error_handler('Core\Error::errorHandler');
set_exception_handler('Core\Error::exceptionHandler');

/**
 * Sesiones
 */
session_start();

/**
 * Routing
 */
// Ajuste temporal para rutas incorrectas
$_SERVER['REQUEST_URI'] = str_replace('/carrito-compra-basico/public/', '', $_SERVER['REQUEST_URI']);

$router = new Core\Router();

// Add the routes
$router->add('', ['controller' => 'Home', 'action' => 'index']);
$router->add('{controller}', ['action' => 'index']);
$router->add('{controller}/{action}');
$router->add('{controller}/{id:\d+}/{action}');
$router->add('{controller}/{token:[\da-f\-]+}/{action}');

$url = $_SERVER['REQUEST_URI'];
$router->dispatch($url);

echo "<pre>Ruta que recibe el router: $url</pre>";
