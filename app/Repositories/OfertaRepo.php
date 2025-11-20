<?php
namespace App\Repositories;

use App\Repositories\DataBaseConnection;
use App\Models\Oferta;
use PDO;
use Exception;

class OfertaRepo {
    private $db;

    public function __construct() {
        $this->db = (new DataBaseConnection())->getConnection();
    }

    //  Crear oferta (devuelve el ID insertado)
    public function insert(Oferta $oferta): int {
        $sql = "INSERT INTO oferta (descripcion, fecha_inicio, fecha_fin, activa, id_empresa)
                VALUES (:descripcion, :fecha_inicio, :fecha_fin, :activa, :id_empresa)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':descripcion' => $oferta->getDescripcion(),
            ':fecha_inicio' => $oferta->getFechaInicio(),
            ':fecha_fin' => $oferta->getFechaFin(),
            ':activa' => $oferta->getActiva(),
            ':id_empresa' => $oferta->getIdEmpresa()
        ]);

        return (int) $this->db->lastInsertId();
    }

    //  Mostrar todas las ofertas de una empresa
    public function findByEmpresaId(int $id_empresa): array {
        $stmt = $this->db->prepare("SELECT * FROM oferta WHERE id_empresa = :id_empresa");
        $stmt->execute([':id_empresa' => $id_empresa]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($r) => new Oferta($r), $rows);
    }

    //  Buscar oferta por id
    public function findById(int $id): ?Oferta {
    $sql = "SELECT 
                o.id_oferta,
                o.descripcion,
                o.fecha_inicio,
                o.fecha_fin,
                e.id_empresa,
                e.nombre_empresa AS nombre_empresa,
                u.gmail AS email_empresa
            FROM oferta o
            JOIN empresa e ON o.id_empresa = e.id_empresa
            JOIN user u ON e.id_user = u.id_user
            WHERE o.id_oferta = :id";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ? new Oferta($row) : null;
}

//Para enviar correo
public function findByIdAsArray(int $id): ?array {
    $sql = "SELECT 
                o.id_oferta,
                o.descripcion,
                o.fecha_inicio,
                o.fecha_fin,
                e.id_empresa,
                e.nombre_empresa AS nombre_empresa,
                u.gmail AS email_empresa
            FROM oferta o
            JOIN empresa e ON o.id_empresa = e.id_empresa
            JOIN user u ON e.id_user = u.id_user
            WHERE o.id_oferta = :id";

    $stmt = $this->db->prepare($sql);
    $stmt->execute(['id' => $id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ?: null; 
}




    //  Editar oferta
    public function update(Oferta $oferta): bool {
        $sql = "UPDATE oferta 
                SET descripcion = :descripcion, 
                    fecha_inicio = :fecha_inicio, 
                    fecha_fin = :fecha_fin, 
                    activa = :activa
                WHERE id_oferta = :id_oferta";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':descripcion' => $oferta->getDescripcion(),
            ':fecha_inicio' => $oferta->getFechaInicio(),
            ':fecha_fin' => $oferta->getFechaFin(),
            ':activa' => $oferta->getActiva(),
            ':id_oferta' => $oferta->getIdOferta()
        ]);
    }

    //  Eliminar oferta
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM oferta WHERE id_oferta = :id");
        return $stmt->execute([':id' => $id]);
    }

    //  Vincular ciclos a una oferta
    public function vincularCiclos(int $id_oferta, array $ids_ciclos): void {
        $sql = "INSERT INTO oferta_ciclo (id_oferta, id_ciclo) VALUES (:id_oferta, :id_ciclo)";
        $stmt = $this->db->prepare($sql);

        foreach ($ids_ciclos as $id_ciclo) {
            $stmt->execute([
                ':id_oferta' => $id_oferta,
                ':id_ciclo' => $id_ciclo
            ]);
        }
    }

    //  Actualizar ciclos vinculados (elimina antiguos y añade nuevos)
    public function actualizarCiclos(int $id_oferta, array $ids_ciclos): void {
        $sqlDelete = "DELETE FROM oferta_ciclo WHERE id_oferta = :id";
        $stmtDelete = $this->db->prepare($sqlDelete);
        $stmtDelete->execute([':id' => $id_oferta]);

        $this->vincularCiclos($id_oferta, $ids_ciclos);
    }

    //  Buscar los ciclos vinculados a una oferta
    public function findCiclosByOferta(int $id_oferta): array {
    $sql = "SELECT c.id_ciclo, c.nombre 
            FROM oferta_ciclo oc
            INNER JOIN ciclo_formativo c ON oc.id_ciclo = c.id_ciclo
            WHERE oc.id_oferta = :id";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id_oferta]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    //  Obtener los alumnos interesados en una oferta concreta
    public function getAlumnosInteresados(int $id_oferta): array {
    $sql = "SELECT a.id_alumno, a.nombre, a.apellido1, a.apellido2, u.gmail AS email, a.cv, a.foto_nombre
            FROM alumno_oferta ao
            INNER JOIN alumno a ON ao.id_alumno = a.id_alumno
            INNER JOIN user u ON a.id_user = u.id_user
            WHERE ao.id_oferta = :id_oferta
            ";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id_oferta' => $id_oferta]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //  Obtener todas las ofertas compatibles con los ciclos del alumno para ver las oferta que hay
    public function findOfertasRecomendadas(int $id_alumno): array {

    $sql = "SELECT DISTINCT o.*, e.nombre_empresa AS nombre_empresa
            FROM oferta o
            INNER JOIN empresa e ON o.id_empresa = e.id_empresa
            LEFT JOIN oferta_ciclo oc ON o.id_oferta = oc.id_oferta
            LEFT JOIN alumno_ciclo ac ON ac.id_ciclo = oc.id_ciclo
            WHERE ac.id_alumno = :id OR ac.id_alumno IS NULL";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id_alumno]);

    $ofertas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($ofertas as &$oferta) {
        $oferta['ciclos'] = $this->findCiclosByOferta($oferta['id_oferta']);
    }

    return $ofertas;
    }

//Devuelve las ofertas donde el alumno ya se ha inscrito

public function findOfertasByAlumno(int $id_alumno): array {

    $sql = "SELECT o.*, e.nombre_empresa AS nombre_empresa
            FROM oferta o
            INNER JOIN empresa e ON o.id_empresa = e.id_empresa
            INNER JOIN alumno_oferta ao ON o.id_oferta = ao.id_oferta
            WHERE ao.id_alumno = :id";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id_alumno]);
    
    $ofertas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($ofertas as &$oferta) {
        $oferta['ciclos'] = $this->findCiclosByOferta($oferta['id_oferta']);
    }

    return $ofertas;
}



    //  Postular alumno a una oferta
    public function postularAlumno(int $id_alumno, int $id_oferta): bool {

    // evitar duplicados
    $sqlCheck = "SELECT 1 FROM alumno_oferta 
                 WHERE id_alumno = :al AND id_oferta = :of";
    $stmtCheck = $this->db->prepare($sqlCheck);
    $stmtCheck->execute([
        ':al' => $id_alumno,
        ':of' => $id_oferta
    ]);

    if ($stmtCheck->fetch()) {
        throw new Exception("Ya estás inscrito en esta oferta.");
    }

    // insertar
    $sql = "INSERT INTO alumno_oferta (id_alumno, id_oferta)
            VALUES (:al, :of)";
    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':al' => $id_alumno,
        ':of' => $id_oferta
    ]);
    }


    //  Obtener todas las ofertas filtradas por alumno
    public function findOfertasFiltradas(int $id_alumno, $empresa, $ciclo, $desde, $hasta): array {

    $sql = "SELECT DISTINCT o.*, e.nombre_empresa AS nombre_empresa
            FROM oferta o
            INNER JOIN empresa e ON o.id_empresa = e.id_empresa
            LEFT JOIN oferta_ciclo oc ON o.id_oferta = oc.id_oferta
            LEFT JOIN alumno_ciclo ac ON ac.id_ciclo = oc.id_ciclo
            WHERE (ac.id_alumno = :id OR ac.id_alumno IS NULL) ";

    $params = [':id' => $id_alumno];

    if (!empty($empresa)) {
        $sql .= " AND e.nombre_empresa LIKE :empresa ";
        $params[':empresa'] = "%$empresa%";
    }

    if (!empty($ciclo)) {
        $sql .= " AND oc.id_ciclo = :ciclo ";
        $params[':ciclo'] = $ciclo;
    }

    if (!empty($desde)) {
        $sql .= " AND o.fecha_inicio >= :desde ";
        $params[':desde'] = $desde;
    }

    if (!empty($hasta)) {
        $sql .= " AND o.fecha_fin <= :hasta ";
        $params[':hasta'] = $hasta;
    }

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    $ofertas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($ofertas as &$oferta) {
        $oferta['ciclos'] = $this->findCiclosByOferta($oferta['id_oferta']);
    }

    return $ofertas;
    }







}
