<?php

namespace src\actions\Contrato;

use src\core\Requisicao;
use src\enum\contrato\ContratoSituacaoEnum;
use src\exception\ContratoCanceladoException;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Contrato;

/**
 * Contrato Update Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoUpdateAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->atualizaContrato();
    }

    /**
     * Atualiza os dados de um Contrato
     * @return void
     */
    private function atualizaContrato() {
        $alteracoes = Requisicao::getInstance()->getDado(); 
        $id = Requisicao::getInstance()->getDado('id', '');
        $contrato = new Contrato();
        $contrato->setId($id);
        
        if (!$contrato->refresh()) {
            throw new RegistroNaoEncontradoException('Contrato');
        }

        $isCancelado = $contrato->getSituacao() == ContratoSituacaoEnum::SITUACAO_CANCELADO->value;

        if ($isCancelado) {
            throw new ContratoCanceladoException();
        }

        $contrato->update($alteracoes);
    }
}