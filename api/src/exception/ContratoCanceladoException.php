<?php

namespace src\exception;

use Exception;

/**
 * Contrato Cancelado Exception
 * @package src
 * @subpackage exception
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 17/06/2026
 */
class ContratoCanceladoException extends Exception {

    /** @inheritDoc */
    public function __construct($message = "Não é possível alterar o contrato pois o mesmo está cancelado", $code = 400) {
        parent::__construct($message, $code);
    }
}