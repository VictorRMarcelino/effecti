<?php

namespace src\controller;

use src\actions\Contrato\ContratoDestroyAction;
use src\actions\Contrato\ContratoStoreAction;
use src\actions\Contrato\ContratoUpdateAction;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\model\Contrato;

/**
 * Contrato Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoController {

    /**
     * Retorna para retornar a lista dos Contratos
     * @return void
     */
    public function index() {
        Requisicao::getInstance()->setRetorno(Contrato::all());
    }

    /**
     * Rota para incluir um novo Contrato
     * @return void
     */
    public function store() {
        (new ContratoStoreAction())->handle();
    }

    /**
     * Retorna para retornar os dados específicos de um cliente
     * @throws RegistroNaoEncontradoException
     */
    public function show() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $contrato = new Contrato();
        $contrato->setId($id);
        
        if (!$contrato->refresh()) {
            throw new RegistroNaoEncontradoException('Contrato');
        }

        Requisicao::getInstance()->setRetorno([$contrato]);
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