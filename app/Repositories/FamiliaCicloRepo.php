<?php
namespace App\Repositories;

use PDO;
use App\Repositories\DataBaseConnection;

class FamiliaCicloRepo {
    private $db;

    public function __construct() {
        $this->db = (new DataBaseConnection())->getConnection();
    }

    //  Devuelve todas las familias profesionales.
     
    public function findAllFamilias(): array {
        $stmt = $this->db->query("
            SELECT id_familia, nombre 
            FROM familia_profesional 
            ORDER BY nombre ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Devuelve todos los ciclos formativos.

    public function findAllCiclos(): array {
        $stmt = $this->db->query("
            SELECT id_ciclo, nombre, descripcion
            FROM ciclo_formativo
            ORDER BY nombre ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Devuelve los ciclos de una familia específica.
    public function findCiclosByFamilia(int $id_familia): array {
        $sql = "
            SELECT c.id_ciclo, c.nombre, c.descripcion
            FROM ciclo_formativo c
            INNER JOIN familia_ciclo fc ON c.id_ciclo = fc.id_ciclo
            WHERE fc.id_familia = ?
            ORDER BY c.nombre ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Devuelve todas las familias con sus ciclos asociados (agrupadas).
     
    public function findAllWithCiclos(): array {
        $sql = "
            SELECT f.id_familia, f.nombre AS familia_nombre, 
                   c.id_ciclo, c.nombre AS ciclo_nombre
            FROM familia_profesional f
            LEFT JOIN familia_ciclo fc ON f.id_familia = fc.id_familia
            LEFT JOIN ciclo_formativo c ON fc.id_ciclo = c.id_ciclo
            ORDER BY f.nombre, c.nombre;
        ";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Agrupar por familia
        $resultado = [];
        foreach ($rows as $row) {
            $idFam = $row['id_familia'];
            if (!isset($resultado[$idFam])) {
                $resultado[$idFam] = [
                    'id_familia' => $idFam,
                    'familia' => $row['familia_nombre'],
                    'ciclos' => []
                ];
            }
            if (!empty($row['id_ciclo'])) {
                $resultado[$idFam]['ciclos'][] = [
                    'id_ciclo' => $row['id_ciclo'],
                    'nombre' => $row['ciclo_nombre']
                ];
            }
        }
        return array_values($resultado);
    }
}


