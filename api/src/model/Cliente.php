<?php

namespace src\model;

use JsonSerializable;
use Override;

/**
 * Cliente
 * @package src
 * @subpackage model
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Cliente extends Model implements JsonSerializable{

    protected string $table = 'clientes';

    private $id;
    private $nome;
    private $email;
    private $cpf_cnpj;
    private $situacao;

    /**
     * Get the value of id
     * @return string
     */ 
    public function getId() {
        return $this->id;
    }

    /**
     * Set the value of id
     * @param string $id
     */ 
    public function setId($id){
        $this->id = $id;
    }

    /**
     * Get the value of nome
     * @return string
     */ 
    public function getNome() {
        return $this->nome;
    }

    /**
     * Set the value of nome
     * @param string $nome
     */ 
    public function setNome($nome) {
        $this->nome = $nome;
    }

    /**
     * Get the value of email
     * @return string
     */ 
    public function getEmail() {
        return $this->email;
    }

    /**
     * Set the value of email
     * @param string $email
     */ 
    public function setEmail($email) {
        $this->email = $email;
    }

    /**
     * Get the value of cpf_cnpj
     * @return string
     */ 
    public function getCpf_cnpj() {
        return $this->cpf_cnpj;
    }

    /**
     * Set the value of cpf_cnpj
     * @param string $cpf_cnpj
     */ 
    public function setCpfCnpj($cpf_cnpj){
        $this->cpf_cnpj = $cpf_cnpj;
    }

    /**
     * Get the value of situacao
     * @return int
     */ 
    public function getSituacao() {
        return $this->situacao;
    }

    /**
     * Set the value of situacao
     * @param int $situacao
     */ 
    public function setSituacao($situacao){
        $this->situacao = $situacao;
    }

    #[Override]
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'email' => $this->email,
            'cpf_cnpj' => $this->cpf_cnpj,
            'situacao' => $this->situacao
        ];
    }
}