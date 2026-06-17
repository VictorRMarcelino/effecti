<?php

namespace routes;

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