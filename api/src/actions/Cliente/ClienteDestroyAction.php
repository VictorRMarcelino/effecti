<?php

namespace src\actions\cliente;

use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Cliente;

/**
 * Cliente Destroy Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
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