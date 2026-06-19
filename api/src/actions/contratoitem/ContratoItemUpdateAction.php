<?php

namespace src\actions\ContratoItem;

use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\ContratoItem;

/**
 * Contrato Item Update Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoItemUpdateAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->atualizaContratoItem();
    }

    /**
     * Atualiza os dados de um Item de Contrato
     * @return void
     */
    private function atualizaContratoItem() {
        $alteracoes = Requisicao::getInstance()->getDado(); 
        $id = Requisicao::getInstance()->getDado('id', '');
        $ContratoItem = new ContratoItem();
        $ContratoItem->setId($id);
        
        if (!$ContratoItem->refresh()) {
            throw new RegistroNaoEncontradoException('Item de Contrato');
        }

        $ContratoItem->update($alteracoes);
    }
}