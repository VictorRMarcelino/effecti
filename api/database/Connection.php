<?php

namespace api\database;

use PDO;
use PDOException;

/**
 * Connection
 * @package api
 * @subpackage database
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
class Connection {

    private static $conn = null;

    /**
     * Retorna a conexão com o banco de dados
     * @throws PDOException
     * @return PDO
     */
    public static function getInstance() {
        if (is_null(self::$conn)) {
            try {
                $host = $_ENV['DB_HOST'];
                $port = $_ENV['DB_PORT'];
                $dbname = $_ENV['DB_DBNAME'];
                $user = $_ENV['DB_USER'];
                $pass = $_ENV['DB_PASS'];
                $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $host, $port, $dbname);
                self::$conn = new PDO($dsn, $user, $pass);
            } catch (PDOException $ex) {
                throw new $ex;
            }
        }

        return self::$conn;
    }
}