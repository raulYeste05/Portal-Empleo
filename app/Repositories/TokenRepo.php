<?php
namespace App\Repositories;

use App\Repositories\DataBaseConnection;
use PDO;
use Exception;

class TokenRepo {
    private $pdo;

    public function __construct() {
        $this->pdo = (new DataBaseConnection())->getConnection();
    }

    //  Guardar token
    public function guardarToken(int $idUser, string $token): bool {
        try {
            $sql = "INSERT INTO token (id_user, token, fecha_creacion) VALUES (:id_user, :token, NOW())";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                'id_user' => $idUser,
                'token' => $token
            ]);
        } catch (Exception $e) {
            throw new Exception("Error al guardar token: " . $e->getMessage());
        }
    }
}
