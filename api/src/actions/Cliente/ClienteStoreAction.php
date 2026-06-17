<?php

namespace src\actions\Cliente;

use database\Connection;
use Exception;
use http\Requisicao;
use src\enum\cliente\ClienteSituacaoEnum;
use src\interfaces\ActionInterface;
use Ulid\Ulid;

class ClienteStoreAction implements ActionInterface{

    /** @inheritDoc */
    public function handle() {
        $this->insereUsuario();
    }

    /**
     * Insere o novo usuário
     * @return void
     */
    private function insereUsuario() {
        $id = $this->geraIdNovoUsuario();
        $nome = Requisicao::getInstance()->getDado('nome', '');
        $email = Requisicao::getInstance()->getDado('email', '');
        $cpfcnpj = Requisicao::getInstance()->getDado('cpf_cnpj', '');
        $query = sprintf('INSERT INTO clientes VALUES (?, ?, ?, ?, ?)');
        $statement = Connection::getInstance()->prepare($query);
        $statement->execute([$id, $nome, $email, $cpfcnpj, ClienteSituacaoEnum::SITUACAO_ATIVO->value]);
    }

    /**
     * Verifica se o CPF/CNPJ informado já foi cadastrado
     * @param string $cpfcnpj
     * @throws Exception
     * @return void
     */
    private function validaCpfCnpjCadastrado(string $cpfcnpj) {
        $query = 'SELECT count(1) FROM clientes WHERE cpf_cnpj = ?';
        $statement = Connection::getInstance()->prepare($query);
        $statement->execute($cpfcnpj);
        
        if ($statement->fetchColumn() == 1) {
            throw new Exception('CPF/CNPJ já está cadastrado no sistema.', 400);   
        }
    }

    /**
     * Gera um ID para o novo usuário
     * @return string
     */
    private function geraIdNovoUsuario() {
        return (string) Ulid::generate();
    }
}