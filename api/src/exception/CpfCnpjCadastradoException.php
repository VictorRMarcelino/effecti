<?php

namespace src\exception;

use Exception;

/**
 * CPF/CNPJ Cadastrado Exception
 * @package src
 * @subpackage exception
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 17/06/2026
 */
class CpfCnpjCadastradoException extends Exception {

    /** @inheritDoc */
    public function __construct($message = "O CPF/CNPJ informado já está cadastrado", $code = 400) {
        parent::__construct($message, $code);
    }
}