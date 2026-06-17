<?php

namespace src\actions\cliente;

use Exception;
use http\Requisicao;
use src\interfaces\ActionInterface;
use src\model\Cliente;

class ClienteUpdateAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->atualizaCliente();
    }

    /**
     * Atualiza os dados de um cliente
     * @return void
     */
    private function atualizaCliente() {
        $alteracoes = Requisicao::getInstance()->getDado(); 
        $id = Requisicao::getInstance()->getDado('id', '');
        $cliente = new Cliente();
        $cliente->setId($id);
        
        if (!$cliente->refresh()) {
            throw new Exception('Usuário não encontrado!', 400);
        }

        $cliente->update($alteracoes);
    }
}