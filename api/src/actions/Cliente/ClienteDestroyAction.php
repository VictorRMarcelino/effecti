<?php

namespace src\actions\cliente;

use Exception;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Cliente;

class ClienteDestroyAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->deleteCliente();
    }

    /**
     * Deleta um cliente
     * @return void
     */
    private function deleteCliente() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $cliente = new Cliente();
        $cliente->setId($id);
        
        if (!$cliente->refresh()) {
            throw new RegistroNaoEncontradoException('Cliente');
        }

        $cliente->destroy();
    }
}