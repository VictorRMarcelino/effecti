<?php

namespace src\controller;

use src\actions\cliente\ClienteDestroyAction;
use src\actions\cliente\ClienteStoreAction;
use src\actions\cliente\ClienteUpdateAction;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\model\Cliente;

/**
 * Cliente Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ClienteController {

    /**
     * Retorna para retornar a lista dos clientes
     * @return void
     */
    public function index() {
        Requisicao::getInstance()->setRetorno(Cliente::all());
    }

    /**
     * Rota para incluir um novo cliente
     * @return void
     */
    public function store() {
        (new ClienteStoreAction())->handle();
    }

    /**
     * Rota para retornar os dados específicos de um cliente
     * @throws RegistroNaoEncontradoException
     */
    public function show() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $cliente = new Cliente();
        $cliente->setId($id);
        
        if (!$cliente->refresh()) {
            throw new RegistroNaoEncontradoException('Cliente');
        }

        Requisicao::getInstance()->setRetorno([$cliente]);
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