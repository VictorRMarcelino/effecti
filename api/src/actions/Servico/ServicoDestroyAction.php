<?php

namespace src\actions\Servico;

use Exception;
use src\core\Requisicao;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Servico;

class ServicoDestroyAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->deleteServico();
    }

    /**
     * Deleta um Serviço
     * @return void
     */
    private function deleteServico() {
        $id = Requisicao::getInstance()->getDado('id', '');
        $Servico = new Servico();
        $Servico->setId($id);
        
        if (!$Servico->refresh()) {
            throw new RegistroNaoEncontradoException('Serviço');
        }

        $Servico->destroy();
    }
}