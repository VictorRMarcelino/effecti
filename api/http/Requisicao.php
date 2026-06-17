<?php

namespace http;

class Requisicao {

    private $dados;

    /** @inheritDoc */
    public function __construct() {
        $this->carregaDadosRequisicao();
    }

    /**
     * Carrega os dados enviados na requisição
     * @return void
     */
    private function carregaDadosRequisicao() {
        $jsonContudo = file_get_contents('php://input');
        $this->dados = json_decode($jsonContudo, true);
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
    public function getDado(string $dado = '', mixed $default = bool) {
        if ($dado == '') {
            return $this->dados;
        }

        return isset($this->dados[$dado]) ? $this->dados[$dado] : $default; 
    }
}