<?php

namespace src\interfaces;

interface ActionInterface {

    /**
     * Processamento da action
     * @return void
     */
    public function handle();
}