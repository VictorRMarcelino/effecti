<?php

use routes\Router;
use src\controller\ClienteController;

$router = Router::getInstance();
$router->get('/cliente/', ClienteController::class . '@index');
$router->post('/cliente/store', ClienteController::class . '@store');
$router->put('/cliente/update', ClienteController::class . '@update');
$router->delete('/cliente/destroy', ClienteController::class . '@destroy');