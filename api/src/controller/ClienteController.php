<?php

namespace src\controller;

use src\actions\cliente\ClienteDestroyAction;
use src\actions\cliente\ClienteStoreAction;
use src\actions\cliente\ClienteUpdateAction;

/**
 * Cliente Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ClienteController {

    /**
     * Rota para incluir um novo cliente
     * @return void
     */
    public function store() {
        (new ClienteStoreAction())->handle();
    }

    /**
     * Rota para atualizar um cliente
     * @return void
     */
    public function update() {
        (new ClienteUpdateAction())->handle();
    }

    /**
     * Rota para excluir um cliente
     * @return void
     */
    public function destroy() {
        (new ClienteDestroyAction())->handle();
    }
}