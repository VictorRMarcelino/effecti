<?php

namespace src\actions\Servico;

use Exception;
use src\core\Requisicao;
use src\interfaces\ActionInterface;
use src\model\Servico;

class ServicoUpdateAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->atualizaServico();
    }

    /**
     * Atualiza os dados de um Servico
     * @return void
     */
    private function atualizaServico() {
        $alteracoes = Requisicao::getInstance()->getDado(); 
        $id = Requisicao::getInstance()->getDado('id', '');
        $Servico = new Servico();
        $Servico->setId($id);
        
        if (!$Servico->refresh()) {
            throw new Exception('Serviço não encontrado!', 400);
        }

        $Servico->update($alteracoes);
    }
}