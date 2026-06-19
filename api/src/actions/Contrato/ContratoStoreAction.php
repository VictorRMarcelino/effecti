<?php

namespace src\actions\Contrato;

use src\core\Requisicao;
use src\enum\contrato\ContratoSituacaoEnum;
use src\interfaces\ActionInterface;
use src\model\Contrato;
use Ulid\Ulid;

/**
 * Contrato Store Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoStoreAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->insereContrato();
    }

    /**
     * Insere o novo Contrato
     * @return void
     */
    private function insereContrato() {
        $id = $this->geraIdNovoContrato();
        $cliente_id = Requisicao::getInstance()->getDado('cliente_id', '');
        $data_inicio = Requisicao::getInstance()->getDado('data_inicio', '');
        $data_termino = Requisicao::getInstance()->getDado('data_termino', null);
        $situacao = Requisicao::getInstance()->getDado('situacao', ContratoSituacaoEnum::SITUACAO_ATIVO->value);
        Contrato::create(['id' => $id,
                          'cliente_id' => $cliente_id,
                          'data_inicio' => $data_inicio,
                          'data_termino' => $data_termino,
                          'situacao' => $situacao]);
    }

    /**
     * Gera um ID para o novo contrato
     * @return string
     */
    private function geraIdNovoContrato() {
        return (string) Ulid::generate();
    }
}