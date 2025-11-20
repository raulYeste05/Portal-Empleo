<?php
namespace App\Repositories;

use App\Repositories\DatabaseConnection;
use PDO;
use Exception;

//Objeto User
class UserRepo {
    private $db;

    public function __construct() {
        $this->db = (new DatabaseConnection())->getConnection();
    }

    public function insert($data) {
    try {

        //  Generar HASH seguro de la contraseña
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        //  Insertar usuario con contraseña cifrada
        $sql = "INSERT INTO user (gmail, password, id_rol)
                VALUES (:gmail, :password, :id_rol)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':gmail'    => $data['gmail'],
            ':password' => $passwordHash,
            ':id_rol'   => $data['id_rol']
        ]);

        return $this->db->lastInsertId();

    } catch (Exception $e) {
        throw new Exception("Error al insertar usuario: " . $e->getMessage());
    }
    }

    
     public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE gmail = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Marca el primer login para que te llegue el correo con HogMail
    public function marcarPrimerLogin($id_user){
    $sql = "UPDATE user SET primer_login = 0 WHERE id_user = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id_user]);
    }


}
