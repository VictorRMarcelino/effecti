<?php

namespace src\interfaces;

/**
 * Action Interface
 * @package src
 * @subpackage interfaces
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
interface ActionInterface {

    /**
     * Processamento da action
     * @return void
     */
    public function handle();
}