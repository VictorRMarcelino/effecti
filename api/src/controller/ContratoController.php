<?php

namespace src\controller;

use src\actions\Contrato\ContratoDestroyAction;
use src\actions\Contrato\ContratoStoreAction;
use src\actions\Contrato\ContratoUpdateAction;

/**
 * Contrato Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoController {

    /**
     * Rota para incluir um novo Contrato
     * @return void
     */
    public function store() {
        (new ContratoStoreAction())->handle();
    }

    /**
     * Rota para atualizar um Contrato
     * @return void
     */
    public function update() {
        (new ContratoUpdateAction())->handle();
    }

    /**
     * Rota para excluir um Contrato
     * @return void
     */
    public function destroy() {
        (new ContratoDestroyAction())->handle();
    }
}