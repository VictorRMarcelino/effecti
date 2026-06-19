<?php

namespace src\exception;

use Exception;

/**
 * Email Inválido Exception
 * @package src
 * @subpackage exception
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 17/06/2026
 */
class EmailInvalidoException extends Exception {

    /** @inheritDoc */
    public function __construct($message = "O formato do e-mail informado é inválido", $code = 400) {
        parent::__construct($message, $code);
    }
}