<?php

namespace src\actions\ContratoItem;

use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\ContratoItem;

class ContratoItemDestroyAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->deleteContratoItem();
    }

    /**
     * Deleta um Serviço
     * @return void
     */
    private function deleteContratoItem() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $ContratoItem = new ContratoItem();
        $ContratoItem->setId($id);
        
        if (!$ContratoItem->refresh()) {
            throw new RegistroNaoEncontradoException('Item de Contrato');
        }

        $ContratoItem->destroy();
    }
}