<?php

namespace src\actions\Servico;

use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Servico;

/**
 * Serviço Update Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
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
            throw new RegistroNaoEncontradoException('Serviço');
        }

        $Servico->update($alteracoes);
    }
}