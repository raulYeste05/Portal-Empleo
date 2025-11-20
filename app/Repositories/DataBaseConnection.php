<?php
namespace App\Repositories;

use PDO;
use PDOException;

class DataBaseConnection {
    private $host = 'db';
    private $dbname = 'portal_empleo';
    private $user = 'root';
    private $pass = 'root';

    public function getConnection() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $pdo = new PDO($dsn, $this->user, $this->pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            throw new \Exception("Error de conexión: " . $e->getMessage());
        }
    }
}
