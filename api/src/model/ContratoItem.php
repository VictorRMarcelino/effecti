<?php

namespace src\model;

use JsonSerializable;

/**
 * Contrato Item
 * @package src
 * @subpackage model
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class ContratoItem extends Model implements JsonSerializable {

    protected string $table = 'contrato_itens';

    private $id;
    private $contrato_id;
    private $servico_id;
    private $quantidade;
    private $valor_unitario;
    private $qtd_itens_desconto;
    private $percentual_desconto;

    /**
     * Get the value of id
     * @return int
     */ 
    public function getId() {
        return $this->id;
    }

    /**
     * Set the value of id
     * @param int $id
     */ 
    public function setId($id) {
        $this->id = $id;
    }

    /**
     * Get the value of contrato_id
     * @return int
     */ 
    public function getContratoId() {
        return $this->contrato_id;
    }

    /**
     * Set the value of contrato_id
     * @param int $contrato_id
     */ 
    public function setContratoId($contrato_id) {
        $this->contrato_id = $contrato_id;
    }

    /**
     * Get the value of servico_id
     * @return string
     */ 
    public function getServicoId() {
        return $this->servico_id;
    }

    /**
     * Set the value of servico_id
     * @param string $servico_id
     */ 
    public function setServicoId($servico_id) {
        $this->servico_id = $servico_id;
    }

    /**
     * Get the value of quantidade
     * @return int
     */ 
    public function getQuantidade() {
        return $this->quantidade;
    }

    /**
     * Set the value of quantidade
     * @param int $quantidade
     */ 
    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }

    /**
     * Get the value of valor_unitario
     * @return float
     */ 
    public function getValorUnitario() {
        return $this->valor_unitario;
    }

    /**
     * Set the value of valor_unitario
     * @param float $valor_unitario
     */ 
    public function setValorUnitario($valor_unitario) {
        $this->valor_unitario = $valor_unitario;
    }

    /**
     * Get the value of qtd_itens_desconto
     * @return int
     */ 
    public function getQtdItensDesconto() {
        return $this->qtd_itens_desconto;
    }

    /**
     * Set the value of qtd_itens_desconto
     * @param int $qtd_itens_desconto
     */ 
    public function setQtdItensDesconto($qtd_itens_desconto){
        $this->qtd_itens_desconto = $qtd_itens_desconto;
    }

    /**
     * Get the value of percentual_desconto
     * @return int
     */ 
    public function getPercentualDesconto() {
        return $this->percentual_desconto;
    }

    /**
     * Set the value of percentual_desconto
     * @param int $percentual_desconto
     */ 
    public function setPercentualDesconto($percentual_desconto) {
        $this->percentual_desconto = $percentual_desconto;
    }

    /**
     * Retorna o valor final do item do contrato
     * @return float|int
     */
    public function getValorFinal() {
        $valor = ($this->quantidade * $this->valor_unitario);

        if ($this->quantidade >= $this->qtd_itens_desconto) {
            $valor -= (($valor * $this->percentual_desconto) / 100);
        }

        return $valor;
    }

    /** @inheritDoc */
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'contrato_id' => $this->contrato_id,
            'servico_id' => $this->servico_id,
            'quantidade' => $this->quantidade,
            'valor_unitario' => number_format($this->valor_unitario, 2, ',', '.'),
            'qtd_itens_desconto' => $this->qtd_itens_desconto,
            'percentual_desconto' => $this->percentual_desconto,
        ];
    }
}