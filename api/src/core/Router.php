<?php

namespace src\core;

/**
 * Router
 * @package src
 * @subpackage core
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Router {

    /**
     * Retorna uma instância estática do roteador
     * @return \Bramus\Router\Router
     */
    public static function getInstance() {
        static $router = null;
        $router ??= new \Bramus\Router\Router();
        return $router;
    }
}