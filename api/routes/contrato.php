<?php

use src\controller\ContratoController;
use src\core\Router;

$router = Router::getInstance();
$router->get('/contrato/', ContratoController::class . '@index');
$router->post('/contrato/store', ContratoController::class . '@store');
$router->get('/contrato/show', ContratoController::class . '@show');
$router->put('/contrato/update', ContratoController::class . '@update');
$router->delete('/contrato/destroy', ContratoController::class . '@destroy');