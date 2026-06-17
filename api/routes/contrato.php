<?php

use routes\Router;
use src\controller\ContratoController;

$router = Router::getInstance();
$router->get('/contrato/', ContratoController::class . '@index');
$router->post('/contrato/store', ContratoController::class . '@store');
$router->put('/contrato/update', ContratoController::class . '@update');
$router->delete('/contrato/destroy', ContratoController::class . '@destroy');