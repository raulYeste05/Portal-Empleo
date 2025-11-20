<?php
namespace App\Repositories;

use App\Models\CicloFormativo;
use Exception;
use PDO;

class CicloRepo {
    private $db;

    public function __construct() {
        $this->db = (new DatabaseConnection())->getConnection();
    }

    // Obtener todos los ciclos como OBJETOS
    public function findAll(): array {
    $sql = "SELECT id_ciclo AS id_ciclo, nombre AS nombre 
            FROM ciclo_formativo 
            ORDER BY nombre";

    $stmt = $this->db->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Forzar saneamiento por si PDO trae objetos vacíos
    $ciclos = [];
    foreach ($result as $row) {
        $ciclos[] = [
            "id_ciclo" => $row["id_ciclo"] ?? null,
            "nombre"   => $row["nombre"] ?? null
        ];
    }

    return $ciclos;
    }


    // Obtener un ciclo por ID
    public function findById(int $id): ?CicloFormativo {
        $stmt = $this->db->prepare("SELECT * FROM ciclo_formativo WHERE id_ciclo = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new CicloFormativo($row) : null;
    }
}

