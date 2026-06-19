<?php

namespace src\core;

/**
 * Requisição
 * @package src
 * @subpackage core
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Requisicao {

    private $dados;
    private $code = 200;
    private $retorno;

    /** @inheritDoc */
    public function __construct() {
        $this->carregaDadosRequisicao();
    }

    /**
     * Carrega os dados enviados na requisição
     * @return void
     */
    private function carregaDadosRequisicao() {
        $queryParams = $_GET;
        $jsonConteudo = json_decode(file_get_contents('php://input'), true);

        if (is_null($jsonConteudo)) {
            $jsonConteudo = [];
        }

        $dados = array_merge($queryParams, $jsonConteudo);
        $this->dados = $dados;
    }

    /**
     * Retorna uma instância estática da requisição
     * @return Requisicao
     */
    public static function getInstance(): Requisicao {
        static $requisicao = null;
        $requisicao ??= new self();
        return $requisicao;
    }

    /**
     * Retorna o valor de um dado recebido na requisição
     * @param string $dado
     * @param mixed $default
     */
    public function getDado(string $dado = '', mixed $default = false) {
        if ($dado == '') {
            return $this->dados;
        }

        return isset($this->dados[$dado]) ? $this->dados[$dado] : $default; 
    }

    /**
     * Envia a resposta da requisição
     * @return void
     */
    public function response() {
        $code = $this->getCode();
        echo json_encode(['retorno' => $this->getRetorno()]);
        http_response_code($code);
    }

    /**
     * Get the value of code
     * @return int
     */ 
    public function getCode() {
        return $this->code;
    }

    /**
     * Set the value of code
     * @param int
     *
     */ 
    public function setCode($code) {
        $this->code = $code;
    }

    /**
     * Get the value of retorno
     * @return array
     */ 
    public function getRetorno() {
        return $this->retorno;
    }

    /**
     * Set the value of retorno
     * @param array $retorno
     */ 
    public function setRetorno(array $retorno){
        $this->retorno = $retorno;
    }
}