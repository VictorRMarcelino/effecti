<?php

namespace src\actions\Contrato;

use Exception;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Contrato;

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

        $contrato->update($alteracoes);
    }
}