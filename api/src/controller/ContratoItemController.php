<?php

namespace src\controller;

use src\actions\ContratoItem\ContratoItemDestroyAction;
use src\actions\ContratoItem\ContratoItemStoreAction;
use src\actions\ContratoItem\ContratoItemUpdateAction;

/**
 * ContratoItem Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoItemController {

    /**
     * Rota para incluir um novo ContratoItem
     * @return void
     */
    public function store() {
        (new ContratoItemStoreAction())->handle();
    }

    /**
     * Rota para atualizar um ContratoItem
     * @return void
     */
    public function update() {
        (new ContratoItemUpdateAction())->handle();
    }

    /**
     * Rota para excluir um ContratoItem
     * @return void
     */
    public function destroy() {
        (new ContratoItemDestroyAction())->handle();
    }
}