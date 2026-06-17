<?php

use src\controller\ContratoItemController;
use src\core\Router;

$router = Router::getInstance();
$router->get('/contrato_item/', ContratoItemController::class . '@index');
$router->post('/contrato_item/store', ContratoItemController::class . '@store');
$router->get('/contrato_item/show', ContratoItemController::class . '@show');
$router->put('/contrato_item/update', ContratoItemController::class . '@update');
$router->delete('/contrato_item/destroy', ContratoItemController::class . '@destroy');