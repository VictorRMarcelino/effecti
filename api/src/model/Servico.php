<?php

namespace src\model;

use JsonSerializable;

/**
 * Servico
 * @package src
 * @subpackage model
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Servico extends Model implements JsonSerializable {

    protected string $table = 'servicos';

    private $id;
    private $nome;
    private $valor_base_mensal;

    /**
     * Get the value of id
     */ 
    public function getId() {
        return $this->id;
    }

    /**
     * Set the value of id
     * @param int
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
     * Get the value of valor_base_mensal
     * @return float
     */ 
    public function getValorBaseMensal() {
        return $this->valor_base_mensal;
    }

    /**
     * Set the value of valor_base_mensal
     * @param float
     */ 
    public function setValorBaseMensal($valor_base_mensal) {
        $this->valor_base_mensal = $valor_base_mensal;
    }

    /** @inheritDoc */
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'valor_base_mensal' => number_format($this->valor_base_mensal, 2, ',', '.')
        ];
    }
}