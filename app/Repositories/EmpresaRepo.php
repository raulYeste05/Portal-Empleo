<?php
namespace App\Repositories;

use App\Repositories\DatabaseConnection;
use App\Models\Empresa;
use PDO;
use Exception;

class EmpresaRepo {
    private $db;

    public function __construct() {
        $this->db = (new DatabaseConnection())->getConnection();
    }

    //  Insertar nueva empresa
    public function insert(Empresa $empresa): int {
    try {
        $sql = "INSERT INTO empresa 
                (nombre_empresa, direccion, correo_oficial, correo_contacto, tlf_contacto, logotipo, id_user)
                VALUES 
                (:nombre_empresa, :direccion, :correo_oficial, :correo_contacto, :tlf_contacto, :logotipo, :id_user)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre_empresa' => $empresa->getNombreEmpresa(),
            ':direccion' => $empresa->getDireccion(),
            ':correo_oficial' => $empresa->getCorreoOficial(),
            ':correo_contacto' => $empresa->getCorreoContacto(),
            ':tlf_contacto' => $empresa->getTlfContacto(),
            ':logotipo' => 'DefaultLogotipo.jpg', // valor temporal
            ':id_user' => $empresa->getIdUser(),
        ]);

        $idEmpresa = (int)$this->db->lastInsertId();

        //  Si se sube un logotipo 
        if (!empty($_FILES['logotipo']['name'])) {
            $nombreLogo = "logotipo{$idEmpresa}.jpg";
            $carpeta = __DIR__ . '/../../public/Imagenes/';
            if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

            $ruta = $carpeta . $nombreLogo;
            move_uploaded_file($_FILES['logotipo']['tmp_name'], $ruta);

            // Actualizar el campo logotipo en la base de datos
            $sqlUpdate = "UPDATE empresa SET logotipo = :logotipo WHERE id_empresa = :id";
            $stmtUpdate = $this->db->prepare($sqlUpdate);
            $stmtUpdate->execute([':logotipo' => $nombreLogo, ':id' => $idEmpresa]);
        }

        return $idEmpresa;

    } catch (Exception $e) {
        throw new Exception("Error al insertar empresa: " . $e->getMessage());
    }
}


    //  Obtener todas las empresas
    public function findAll(): array {
        try {
            $sql = "SELECT id_empresa, nombre_empresa, direccion, correo_oficial, correo_contacto, tlf_contacto, logotipo, id_user 
                    FROM empresa";
            $stmt = $this->db->query($sql);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $empresas = [];
            foreach ($result as $row) {
                $empresas[] = new Empresa($row);
            }

            return $empresas;
        } catch (Exception $e) {
            throw new Exception("Error al obtener empresas: " . $e->getMessage());
        }
    }

    //  Actualizar empresa
    public function update(Empresa $empresa): void {
    try {
        //  Consulta actual para mantener el logotipo actual si no se sube uno nuevo
        $sqlSelect = "SELECT logotipo FROM empresa WHERE id_empresa = :id";
        $stmtSelect = $this->db->prepare($sqlSelect);
        $stmtSelect->execute([':id' => $empresa->getIdEmpresa()]);
        $empresaActual = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        $logotipoActual = $empresaActual['logotipo'] ?? 'DefaultLogotipo.jpg';

        //  Si hay un nuevo logotipo subido, reemplázalo
        if (!empty($_FILES['logotipo']['name'])) {
            $nombreLogo = "logotipo{$empresa->getIdEmpresa()}.jpg";
            $carpeta = __DIR__ . '/../../public/Imagenes/';
            if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

            $ruta = $carpeta . $nombreLogo;
            move_uploaded_file($_FILES['logotipo']['tmp_name'], $ruta);

            $logotipoActual = $nombreLogo; // reemplazamos el actual
        }

        //  Actualizamos el resto de datos (manteniendo el logo actual)
        $sql = "UPDATE empresa
                SET nombre_empresa = :nombre_empresa,
                    direccion = :direccion,
                    correo_oficial = :correo_oficial,
                    correo_contacto = :correo_contacto,
                    tlf_contacto = :tlf_contacto,
                    logotipo = :logotipo
                WHERE id_empresa = :id_empresa";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre_empresa' => $empresa->getNombreEmpresa(),
            ':direccion' => $empresa->getDireccion(),
            ':correo_oficial' => $empresa->getCorreoOficial(),
            ':correo_contacto' => $empresa->getCorreoContacto(),
            ':tlf_contacto' => $empresa->getTlfContacto(),
            ':logotipo' => $logotipoActual, // ← importante
            ':id_empresa' => $empresa->getIdEmpresa(),
        ]);

    } catch (Exception $e) {
        throw new Exception("Error al actualizar empresa: " . $e->getMessage());
    }
}


    //  Eliminar empresa
   public function delete(int $id): void {
    try {
        // Buscar id_user asociado
        $stmt = $this->db->prepare("SELECT id_user FROM empresa WHERE id_empresa = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            throw new Exception("Empresa no encontrada");
        }

        $idUser = $row['id_user'];

        // Borrar empresa directamente
        $stmtEmp = $this->db->prepare("DELETE FROM empresa WHERE id_empresa = :id");
        $stmtEmp->execute([':id' => $id]);

        //  Si la empresa tiene user asignado → borrar también el user
        if ($idUser !== null) {
            $stmtUser = $this->db->prepare("DELETE FROM user WHERE id_user = :id_user");
            $stmtUser->execute([':id_user' => $idUser]);
        }

    } catch (Exception $e) {
        throw new Exception("Error al eliminar empresa: " . $e->getMessage());
    }
    }


    // Metodo para obtener empresa por ID
    public function findById(int $id): ?Empresa {
        $stmt = $this->db->prepare("SELECT * FROM empresa WHERE id_empresa = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Empresa($row) : null;
    }

    // Metodo para obtener un usuario por ID
    public function findByUserId(int $idUser): ?array {
    $stmt = $this->db->prepare("SELECT * FROM empresa WHERE id_user = :id");
    $stmt->execute([':id' => $idUser]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
    }



    public function buscarYOrdenar(?string $busqueda = null, ?string $orden = null): array {
    $sql = "SELECT * FROM empresa";
    $params = [];

    // Filtro de búsqueda
    if (!empty($busqueda)) {
        $sql .= " WHERE nombre_empresa LIKE :busqueda
                  OR direccion LIKE :busqueda
                  OR correo_oficial LIKE :busqueda
                  OR tlf_contacto LIKE :busqueda";
        $params[':busqueda'] = "%$busqueda%";
    }

    // Orden
    switch ($orden) {
        case 'nombre':
            $sql .= " ORDER BY nombre_empresa ASC";
            break;
        case 'direccion':
            $sql .= " ORDER BY direccion ASC";
            break;
        case 'correo_oficial':
            $sql .= " ORDER BY correo_oficial ASC";
            break;
        default:
            $sql .= " ORDER BY id_empresa ASC";
    }

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Convertir cada fila en objeto Empresa
    return array_map(fn($r) => new Empresa($r), $rows);
}


//Metodo para tener empresas paginadas
    public function findPaginated(int $limit, int $offset): array {
        $sql = "SELECT * FROM empresa LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int {
        $sql = "SELECT COUNT(*) AS total FROM empresa";
        $stmt = $this->db->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $row['total'];
    }



}
