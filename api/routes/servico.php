<?php

use routes\Router;
use src\controller\ServicoController;

$router = Router::getInstance();
$router->get('/servico/', ServicoController::class . '@index');
$router->post('/servico/store', ServicoController::class . '@store');
$router->put('/servico/update', ServicoController::class . '@update');
$router->delete('/servico/destroy', ServicoController::class . '@destroy');