<?php

namespace src\actions\Contrato;

use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Contrato;

/**
 * Contrato Destroy Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoDestroyAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->deleteContrato();
    }

    /**
     * Deleta um Contrato
     * @return void
     */
    private function deleteContrato() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $contrato = new Contrato();
        $contrato->setId($id);
        
        if (!$contrato->refresh()) {
            throw new RegistroNaoEncontradoException('Contrato');
        }

        $contrato->destroy();
    }
}