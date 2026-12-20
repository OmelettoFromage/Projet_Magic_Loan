<?php

namespace models;

use config\Config;
use PDO;
use PDOStatement;

abstract class BasePDODAO{
    private ?PDO $db=null;

    private function getDB(): PDO{
        if ($this->db === null) {
            $this->db = new PDO(
                Config::get("dsn"),
                Config::get("user"),
                Config::get("pass"),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
            );
        }
    return $this->db;      
    }

    protected function execRequest(string $sql, array $params=null): PDOStatement|false{
        if ($params === null) {
            return $this->getDB()->query($sql);
        }
        $stmt = $this->getDB()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}