<?php

namespace src\controller;

use src\actions\Servico\ServicoDestroyAction;
use src\actions\Servico\ServicoStoreAction;
use src\actions\Servico\ServicoUpdateAction;

/**
 * Servico Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ServicoController {

    /**
     * Rota para incluir um novo Serviço
     * @return void
     */
    public function store() {
        (new ServicoStoreAction())->handle();
    }

    /**
     * Rota para atualizar um Serviço
     * @return void
     */
    public function update() {
        (new ServicoUpdateAction())->handle();
    }

    /**
     * Rota para excluir um Serviço
     * @return void
     */
    public function destroy() {
        (new ServicoDestroyAction())->handle();
    }
}