<?php
namespace App\Helpers;

//Generar token y el veryfind 

use PDO;

class Security {
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }

    public static function verifyToken(PDO $pdo, string $token): ?int {
        $sql = "SELECT id_user FROM token WHERE token = :token";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int)$row['id_user'] : null;
    }
}
