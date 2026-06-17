<?php

namespace src\exception;

use Exception;

/**
 * Primary Key Não Informada Exception
 * @package src
 * @subpackage exception
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 17/06/2026
 */
class PrimaryKeyNaoInformadaException extends Exception {

    /** @inheritDoc */
    public function __construct($message = "Não foi possível recuperar o valor de identificação do registro. Verifique se o mesmo foi fornecido.", $code = 400) {
        parent::__construct($message, $code);
    }
}