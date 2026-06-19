<?php

namespace src\actions\contratoitem;

use src\core\Requisicao;
use src\interfaces\ActionInterface;
use src\model\ContratoItem;

/**
 * Contrato Item Store Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoItemStoreAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->insereContratoItem();
    }

    /**
     * Insere o novo ContratoItem
     * @return void
     */
    private function insereContratoItem() {
        $contrato_id = Requisicao::getInstance()->getDado('contrato_id', '');
        $servico_id = Requisicao::getInstance()->getDado('servico_id', '');
        $quantidade = Requisicao::getInstance()->getDado('quantidade', 0);
        $valor_unitario = Requisicao::getInstance()->getDado('valor_unitario', 0);
        $qtd_itens_desconto = Requisicao::getInstance()->getDado('qtd_itens_desconto', 0);
        $percentual_desconto = Requisicao::getInstance()->getDado('percentual_desconto', 0);
        ContratoItem::create(['contrato_id' => $contrato_id, 
                              'servico_id' => $servico_id,
                              'quantidade' => $quantidade,
                              'valor_unitario' => $valor_unitario,
                              'qtd_itens_desconto' => $qtd_itens_desconto,
                              'percentual_desconto' => $percentual_desconto,]);
    }
}