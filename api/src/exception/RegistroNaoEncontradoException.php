<?php

namespace src\exception;

use Exception;

/**
 * Registro Não Encontrado Exception
 * @package src
 * @subpackage exception
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 17/06/2026
 */
class RegistroNaoEncontradoException extends Exception {

    /** @inheritDoc */
    public function __construct($entidade = "") {
        $message = sprintf('%s não encontrado!', $entidade);
        parent::__construct($message, 400);
    }
}