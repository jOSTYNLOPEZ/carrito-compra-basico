<?php
$router = new Core\Router();

// Ruta principal
$router->add('', ['controller' => 'Home', 'action' => 'index']);

// Rutas del carrito
$router->add('productos', ['controller' => 'ShoppingCart', 'action' => 'catalog']);
$router->add('shoppingcart', ['controller' => 'ShoppingCart', 'action' => 'index']);
$router->add('shoppingcart/add', ['controller' => 'ShoppingCart', 'action' => 'add']);
$router->add('shoppingcart/remove', ['controller' => 'ShoppingCart', 'action' => 'remove']);
