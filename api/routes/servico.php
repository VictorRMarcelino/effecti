<?php

use src\controller\ServicoController;
use src\core\Router;

$router = Router::getInstance();
$router->get('/servico/', ServicoController::class . '@index');
$router->post('/servico/store', ServicoController::class . '@store');
$router->get('/servico/show', ServicoController::class . '@show');
$router->put('/servico/update', ServicoController::class . '@update');
$router->delete('/servico/destroy', ServicoController::class . '@destroy');