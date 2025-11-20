<?php
namespace App\Repositories;

use PDO;
use App\Repositories\DataBaseConnection;

class AlumnoFamiliaRepo {
    private $db;

    public function __construct() {
        $this->db = (new DataBaseConnection())->getConnection();
    }

    // Este metodo sirve para insertar alumno y familia
    public function insert(int $idAlumno, int $idFamilia): void {
        $stmt = $this->db->prepare("
            INSERT INTO alumno_familia (id_alumno, id_familia, fecha_inicio)
            VALUES (?, ?, CURDATE())
        ");
        $stmt->execute([$idAlumno, $idFamilia]);
    }
}
