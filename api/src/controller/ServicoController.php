<?php

namespace src\controller;

use src\actions\Servico\ServicoDestroyAction;
use src\actions\Servico\ServicoStoreAction;
use src\actions\Servico\ServicoUpdateAction;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\model\Servico;

/**
 * Servico Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ServicoController {

    /**
     * Retorna para retornar a lista dos Serviços
     * @return void
     */
    public function index() {
        Requisicao::getInstance()->setRetorno(Servico::all());
    }

    /**
     * Rota para incluir um novo Serviço
     * @return void
     */
    public function store() {
        (new ServicoStoreAction())->handle();
    }

    /**
     * Retorna para retornar os dados específicos de um cliente
     * @throws RegistroNaoEncontradoException
     */
    public function show() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $servico = new Servico();
        $servico->setId($id);
        
        if (!$servico->refresh()) {
            throw new RegistroNaoEncontradoException('Serviço');
        }

        Requisicao::getInstance()->setRetorno([$servico]);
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