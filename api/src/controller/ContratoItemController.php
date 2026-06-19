<?php

namespace src\controller;

use src\actions\ContratoItem\ContratoItemDestroyAction;
use src\actions\ContratoItem\ContratoItemStoreAction;
use src\actions\ContratoItem\ContratoItemUpdateAction;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\model\ContratoItem;

/**
 * ContratoItem Controller
 * @package src
 * @subpackage controller
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoItemController {

    /**
     * Retorna para retornar a lista dos Items dos Contratos
     * @return void
     */
    public function index() {
        $condicoes = [];
        $contrato_id = Requisicao::getInstance()->getDado('contrato_id', '');

        if ($contrato_id != '') {
            $condicoes['contrato_id'] = $contrato_id; 
        }

        Requisicao::getInstance()->setRetorno(ContratoItem::all($condicoes));
    }

    /**
     * Rota para incluir um novo ContratoItem
     * @return void
     */
    public function store() {
        (new ContratoItemStoreAction())->handle();
    }

    /**
     * Retorna para retornar os dados específicos de um cliente
     * @throws RegistroNaoEncontradoException
     */
    public function show() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $contratoItem = new ContratoItem();
        $contratoItem->setId($id);
        
        if (!$contratoItem->refresh()) {
            throw new RegistroNaoEncontradoException('Item de Contrato');
        }

        echo json_encode($contratoItem);
        Requisicao::getInstance()->setRetorno([$contratoItem]);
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