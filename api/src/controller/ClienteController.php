<?php

namespace src\controller;

use src\actions\Cliente\ClienteStoreAction;

/**
 * Cliente Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ClienteController {

    /**
     * Rota para incluir um novo usuário
     * @return void
     */
    public function store() {
        (new ClienteStoreAction())->handle();
    }

    public function update() {}

    public function destroy() {}
}