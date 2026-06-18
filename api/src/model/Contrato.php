<?php

namespace src\model;

use JsonSerializable;

/**
 * Contrato
 * @package src
 * @subpackage model
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Contrato extends Model implements JsonSerializable{

    protected string $table = 'contratos';

    private $id;
    private $cliente_id;
    private $data_inicio;
    private $data_termino;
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
     * @param string id
     */ 
    public function setId($id) {
        $this->id = $id;
    }

    /**
     * Get the value of cliente_id
     * @return int
     */ 
    public function getClienteId() {
        return $this->cliente_id;
    }

    /**
     * Set the value of cliente_id
     * @param int $cliente_id
     */ 
    public function setClienteId($cliente_id) {
        $this->cliente_id = $cliente_id;
    }

    /**
     * Get the value of data_inicio
     * @return string
     */ 
    public function getDataInicio() {
        return $this->data_inicio;
    }

    /**
     * Set the value of data_inicio
     * @param string $data_inicio
     */ 
    public function setDataInicio($data_inicio) {
        $this->data_inicio = $data_inicio;
    }

    /**
     * Get the value of data_termino
     * @return string
     */ 
    public function getDataTermino() {
        return $this->data_termino;
    }

    /**
     * Set the value of data_termino
     * @param string $data_termino
     */ 
    public function setDataTermino($data_termino) {
        $this->data_termino = $data_termino;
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
    public function setSituacao($situacao) {
        $this->situacao = $situacao;
    }

    /**
     * Retorna o valor total do contrato
     * @return int
     */
    public function getValorTotal() {
        $itensContrato = ContratoItem::all(['contrato_id' => $this->id]);
        $valor = 0;

        foreach ($itensContrato as $itemContrato) {
            $valorItemContrato = $itemContrato->getValorFinal();
            $valor += $valorItemContrato;
        }

        return $valor;
    }

    /** @inheritDoc */
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'cliente_id' => $this->cliente_id,
            'data_inicio' => $this->data_inicio,
            'data_termino' => $this->data_termino,
            'situacao' => $this->situacao,
            'valorTotal' => $this->getValorTotal(),
        ];
    }
}