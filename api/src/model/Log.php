<?php

namespace src\model;

/**
 * Log
 * @package src
 * @subpackage model
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Log extends Model {

    protected string $table = 'logs';

    private $id;
    private $code;
    private $message;
}