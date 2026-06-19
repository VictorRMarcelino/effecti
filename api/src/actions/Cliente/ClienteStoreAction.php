<?php

namespace src\actions\cliente;

use src\core\Connection;
use src\core\Requisicao;
use src\enum\cliente\ClienteSituacaoEnum;
use src\exception\CpfCnpjCadastradoException;
use src\exception\EmailInvalidoException;
use src\interfaces\ActionInterface;
use src\model\Cliente;
use Ulid\Ulid;

/**
 * Cliente Store Action
 * @package src
 * @subpackage actions
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ClienteStoreAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->insereCliente();
    }

    /**
     * Insere o novo cliente
     * @return void
     */
    private function insereCliente() {
        $cpfcnpj = preg_replace('/[^0-9]/', '', Requisicao::getInstance()->getDado('cpf_cnpj', ''));
        $email = Requisicao::getInstance()->getDado('email', '');
        $this->validaCpfCnpjCadastrado($cpfcnpj);
        $this->validaFormatoEmail($email);
        $nome = Requisicao::getInstance()->getDado('nome', '');
        $id = $this->geraIdNovoCliente();
        Cliente::create(['id' => $id, 
                        'nome' => $nome, 
                        'email' => $email, 
                        'cpf_cnpj' => $cpfcnpj, 
                        'situacao' => ClienteSituacaoEnum::SITUACAO_ATIVO->value]);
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

    /**
     * Gera um ID para o novo cliente
     * @return string
     */
    private function geraIdNovoCliente() {
        return (string) Ulid::generate();
    }
}