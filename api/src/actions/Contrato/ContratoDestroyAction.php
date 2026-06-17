<?php

namespace src\actions\Contrato;

use Exception;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Contrato;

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