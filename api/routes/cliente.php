<?php

use src\controller\ClienteController;
use src\core\Router;

$router = Router::getInstance();
$router->get('/cliente/', ClienteController::class . '@index');
$router->post('/cliente/store', ClienteController::class . '@store');
$router->get('/cliente/show', ClienteController::class . '@show');
$router->put('/cliente/update', ClienteController::class . '@update');
$router->delete('/cliente/destroy', ClienteController::class . '@destroy');