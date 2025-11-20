<?php
namespace App\Repositories;

use PDO;
use App\Repositories\DataBaseConnection;

class AlumnoCicloRepo {
    private $db;

    public function __construct() {
        $this->db = (new DataBaseConnection())->getConnection();
    }

    // Metodo para insertar un nuevo ciclo en la tabla alumno_ciclo
    public function insert(int $idAlumno, int $idCiclo): void {
        $stmt = $this->db->prepare("
            INSERT INTO alumno_ciclo (id_alumno, id_ciclo, fecha_inicio)
            VALUES (?, ?, CURDATE())
        ");
        $stmt->execute([$idAlumno, $idCiclo]);
    }
}
