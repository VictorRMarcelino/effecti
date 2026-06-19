<?php

namespace src\actions\cliente;

use src\core\Connection;
use src\core\Requisicao;
use src\exception\CpfCnpjCadastradoException;
use src\exception\EmailInvalidoException;
use src\exception\RegistroNaoEncontradoException;
use src\interfaces\ActionInterface;
use src\model\Cliente;

/**
 * Cliente Update Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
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

        if (isset($alteracoes['email'])) {
            $this->validaFormatoEmail($alteracoes['email']);
        }

        $id = Requisicao::getInstance()->getDado('id', '');
        $cliente = new Cliente();
        $cliente->setId($id);
        
        if (!$cliente->refresh()) {
            throw new RegistroNaoEncontradoException('Cliente');
        }

        if (isset($alteracoes['cpf_cnpj']) && $cliente->getCpfCnpj() != $alteracoes['cpf_cnpj']) {
            $this->validaCpfCnpjCadastrado($alteracoes['cpf_cnpj']);
        }

        $cliente->update($alteracoes);
    }

    /**
     * Verifica se o CPF/CNPJ informado já foi cadastrado
     * @param string $cpfcnpj
     * @throws CpfCnpjCadastradoException
     * @return void
     */
    private function validaCpfCnpjCadastrado(string $cpfcnpj) {
        $query = 'SELECT count(1) FROM clientes WHERE cpf_cnpj = ?';
        $statement = Connection::getInstance()->prepare($query);
        $statement->execute([$cpfcnpj]);
        
        if ($statement->fetchColumn() == 1) {
            throw new CpfCnpjCadastradoException(); 
        }
    }

    /**
     * Verifica se o formato do e-mail é válido
     * @param string $email
     * @throws EmailInvalidoException
     */
    private function validaFormatoEmail(string $email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new EmailInvalidoException();
        }
    }
}