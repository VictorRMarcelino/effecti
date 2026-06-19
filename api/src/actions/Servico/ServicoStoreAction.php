<?php

namespace src\actions\Servico;

use src\core\Requisicao;
use src\interfaces\ActionInterface;
use src\model\Servico;

/**
 * Serviço Store Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ServicoStoreAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->insereServico();
    }

    /**
     * Insere o novo Servico
     * @return void
     */
    private function insereServico() {
        $nome = Requisicao::getInstance()->getDado('nome', '');
        $valor_base_mensal = Requisicao::getInstance()->getDado('valor_base_mensal', 0);
        Servico::create(['nome' => $nome, 'valor_base_mensal' => $valor_base_mensal]);
    }
}