<?php

namespace src\model;

use PDO;
use src\core\Connection;
use src\exception\PrimaryKeyNaoInformadaException;

/**
 * Model
 * @package src
 * @subpackage model
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/06/2026
 */
abstract class Model {

    protected string $table = '';

    protected string $key = 'id';

    /**
     * Informa quais campos devem ser ignorados ao alterar um registro
     * @var array
     */
    protected array $camposIgnorados = [];

    /** @inheritDoc*/
    public static function __callStatic($method, $args) {
        $model = new static();

        switch ($method) {
            case 'create':
                $method = 'store';
                break;
            case 'all':
                $method = 'getAll';
                break;
        }

        if (method_exists($model, $method)) {
            return call_user_func_array([$model, $method], $args);
        }
    }

    /** @inheritDoc*/
    public function __set($propriedade, $valor) {
        $partesNomePropriedade = explode('_', $propriedade);
        $metodoPropriedade = implode('', array_map(function($nomePropriedade) {
            return ucfirst($nomePropriedade);
        }, $partesNomePropriedade));

        $method = 'set' . ucfirst($metodoPropriedade);

        if (property_exists($this, $propriedade) && method_exists($this, $method)) {
            call_user_func_array([$this, $method], [$valor]);
        }
    }

    /**
     * Recarrega as informações do modelo com os dados salvos no banco
     * @return bool
     */
    public function refresh(): bool {
        $methodKey = 'get' . ucfirst($this->key);
        $key = $this->$methodKey();

        if ($key == '') {
            throw new PrimaryKeyNaoInformadaException();
        }

        $query = sprintf('SELECT * FROM %s WHERE %s = ?', $this->table, $this->key);
        $statement = Connection::getInstance()->prepare($query);
        $statement->execute([$key]);
        $statement->setFetchMode(PDO::FETCH_INTO, $this);
        
        if (!$statement->fetch()) {
            return false;
        }

        return true;
    }

    /**
     * Retorna todos os registros de uma tabela
     * @param array $condicoes
     * @return array
     */
    public function getAll(array $condicoes = []) {
        $query = sprintf('SELECT * FROM %s WHERE 1 = 1', $this->table);
        $valoresCondicoes = array_values($condicoes);
        
        foreach ($condicoes as $coluna => $valor) {
            $query .= " AND $coluna = ?";
        }
        
        $statement = Connection::getInstance()->prepare($query);
        $statement->setFetchMode(PDO::FETCH_CLASS, get_class($this));
        $statement->execute($valoresCondicoes); 
        return $statement->fetchAll();
    }

    /**
     * Insere um registro no banco
     * @param array $values
     * @return void
     */
    public function store(array $values) {
        $columns = implode(', ', array_keys($values));
        $valuesPrepared = implode(', ', array_fill(0, count($values), '?'));
        $valuesExecute = array_values($values);
        $query = sprintf('INSERT INTO %s (%s) VALUES (%s)', $this->table, $columns, $valuesPrepared);
        $statement = Connection::getInstance()->prepare($query);
        $statement->execute($valuesExecute);
    }

    /**
     * Realiza uma alteração do registro no banco
     * @param array $alteracao
     * @return void
     */
    public function update(array $alteracao) {
        $query = 'UPDATE ' . $this->table;
        $valores = [];
        $alteracoes = '';

        foreach ($alteracao as $coluna => $valor) {
            if ($coluna == $this->key || in_array($coluna, $this->camposIgnorados)) {
                continue;
            }

            if ($alteracoes == '') {
                $alteracoes = "SET $coluna = ?";
            } else {
                $alteracoes .= ", $coluna = ?";
            }

            $valores[] = $valor;
        }

        $query .= ' '. $alteracoes;
        $methodKey = 'get' . ucfirst($this->key);
        $key = $this->$methodKey();

        if (is_string($key)) {
            $key = "'$key'";
        }

        $query .= ' WHERE ' . $this->key . ' = ' . $key;
        $statement = Connection::getInstance()->prepare($query);
        $statement->execute($valores);
    }

    /**
     * Deleta um registro do banco de dados
     * @return void
     */
    public function destroy() {
        $methodKey = 'get' . ucfirst($this->key);
        $key = $this->$methodKey();
        $query = sprintf('DELETE FROM %s WHERE %s = ?', $this->table, $this->key);
        $statement = Connection::getInstance()->prepare($query);
        $statement->execute([$key]);
    }
}