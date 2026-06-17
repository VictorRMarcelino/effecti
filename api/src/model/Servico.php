<?php

namespace src\model;

/**
 * Servico
 * @package src
 * @subpackage model
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Servico {

    private $id;
    private $nome;
    private $valor_base_mensal;

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nome
     */ 
    public function getNome()
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     *
     * @return  self
     */ 
    public function setNome($nome)
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of valor_base_mensal
     */ 
    public function getValor_base_mensal()
    {
        return $this->valor_base_mensal;
    }

    /**
     * Set the value of valor_base_mensal
     *
     * @return  self
     */ 
    public function setValor_base_mensal($valor_base_mensal)
    {
        $this->valor_base_mensal = $valor_base_mensal;

        return $this;
    }
}