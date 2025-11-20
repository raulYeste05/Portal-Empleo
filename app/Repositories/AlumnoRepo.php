<?php
namespace App\Repositories;

use App\Repositories\DatabaseConnection;
use App\Models\Alumno;
use PDO;
use Exception;
use App\Services\GuardaFicheros;

class AlumnoRepo {
    private $db;

    public function __construct() {
        $this->db = (new DatabaseConnection())->getConnection();
    }

    //Obtener todos los alumnos

    public function findAll(): array
    {
        try {
            $sql = "SELECT 
                        a.*,
                        u.gmail AS gmail_user,
                        GROUP_CONCAT(c.nombre SEPARATOR ', ') AS ciclos
                    FROM alumno a
                    LEFT JOIN user u ON a.id_user = u.id_user
                    LEFT JOIN alumno_ciclo ac ON ac.id_alumno = a.id_alumno
                    LEFT JOIN ciclo_formativo c ON ac.id_ciclo = c.id_ciclo
                    GROUP BY a.id_alumno";

            $stmt = $this->db->query($sql);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $alumnos = [];

            foreach ($rows as $row) {
                $alumno = new Alumno();
                $alumno->setId($row["id_alumno"]);
                $alumno->setNombre($row["nombre"]);
                $alumno->setApellido1($row["apellido1"]);
                $alumno->setApellido2($row["apellido2"]);
                $alumno->setTlf($row["tlf"]);
                $alumno->setFNacimiento($row["f_nacimiento"]);
                $alumno->setEmail($row["email"]);
                $alumno->setCv($row["cv"]);
                $alumno->setFoto($row["foto_nombre"]);
                $alumno->setGmailUser($row["gmail_user"]);
                $alumno->setCiclos($row["ciclos"]);

                $alumnos[] = $alumno;   // <-- OBJETO REAL
            }

            return $alumnos;

        } catch (Exception $e) {
            throw new Exception("Error al obtener alumnos: " . $e->getMessage());
        }
    }

    // Metodo para obtener un alumno por su ID
    public function findById(int $id): ?Alumno { 

    $sql = "SELECT 
                a.*,
                u.gmail AS gmail_user,
                GROUP_CONCAT(c.nombre SEPARATOR ', ') AS ciclos
            FROM alumno a
            INNER JOIN user u ON a.id_user = u.id_user
            LEFT JOIN alumno_ciclo ac ON ac.id_alumno = a.id_alumno
            LEFT JOIN ciclo_formativo c ON ac.id_ciclo = c.id_ciclo
            WHERE a.id_alumno = :id
            GROUP BY a.id_alumno";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ? new Alumno($row) : null;
    }


   public function insertarNuevo(array $data, int $id_user): int
{
    try {
        $guardador = new GuardaFicheros();

        // Crear objeto Alumno
        $alumno = new Alumno();
        $alumno->setNombre($data['nombre'] ?? null);
        $alumno->setApellido1($data['apellido1'] ?? null);
        $alumno->setApellido2($data['apellido2'] ?? null);
        $alumno->setTlf($data['tlf'] ?? null);
        $alumno->setFNacimiento(!empty($data['f_nacimiento']) ? $data['f_nacimiento'] : null);
        $alumno->setEmail($data['email'] ?? null);

        //  Detectar si viene un PDF en el form

        $cvPendiente = (!empty($_FILES['cv_pdf']['tmp_name'])) 
                        ? $_FILES['cv_pdf'] 
                        : null;

        // INSERT PRINCIPAL

        $sql = "INSERT INTO alumno
                (nombre, apellido1, apellido2, tlf, f_nacimiento, email, cv, foto_nombre, id_user)
                VALUES (:n, :a1, :a2, :tlf, :fn, :email, :cv, :foto, :id_user)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':n'       => $alumno->getNombre(),
            ':a1'      => $alumno->getApellido1(),
            ':a2'      => $alumno->getApellido2(),
            ':tlf'     => $alumno->getTlf(),
            ':fn'      => $alumno->getFNacimiento(),
            ':email'   => $alumno->getEmail(),
            ':cv'      => null,  // se actualizará luego si existe
            ':foto'    => null,  // se actualizará luego si existe
            ':id_user' => $id_user
        ]);

        $idAlumno = intval($this->db->lastInsertId());
        $alumno->setId($idAlumno);

        // Guardar FOTO Base64 si existe
        if (!empty($data['fotoBase64'])) {

            $foto = $guardador->guardarFotoBase64(
                $data['fotoBase64'],   // base64
                $idAlumno              // ID del alumno
            );

            $this->db->prepare("UPDATE alumno SET foto_nombre = :f WHERE id_alumno = :id")
                     ->execute([':f' => $foto, ':id' => $idAlumno]);
        }

       
        // Guardar CV si existía

        if ($cvPendiente !== null) {

            $cvName = $guardador->guardarCv($idAlumno, $cvPendiente);

            $this->db->prepare("UPDATE alumno SET cv = :cv WHERE id_alumno = :id")
                     ->execute([':cv' => $cvName, ':id' => $idAlumno]);
        }

        // Guardar ciclo si existe
   
        if (!empty($data['id_ciclo'])) {
            $this->insertarAlumnoCiclo($idAlumno, $data['id_ciclo']);
        }

        return $idAlumno;

    } catch (Exception $e) {
        throw new Exception("Error al insertar alumno: " . $e->getMessage());
    }
    }




    //  Actualizar alumno (recibe objeto Alumno para la carga masiva)
public function update(array $data): void
{
    try {
     
        // Crear objeto Alumno
     
        $alumno = new Alumno();
        $alumno->setId($data['id_alumno']);
        $alumno->setNombre($data['nombre'] ?? null);
        $alumno->setApellido1($data['apellido1'] ?? null);
        $alumno->setApellido2($data['apellido2'] ?? null);
        $alumno->setTlf($data['tlf'] ?? null);
        $alumno->setFNacimiento(!empty($data['f_nacimiento']) ? $data['f_nacimiento'] : null);
        $alumno->setEmail($data['email'] ?? null);

    
        // Cargar valores actuales desde BD
       
        $stmt = $this->db->prepare("SELECT foto_nombre, cv FROM alumno WHERE id_alumno = :id");
        $stmt->execute([':id' => $alumno->getId()]);
        $actual = $stmt->fetch(PDO::FETCH_ASSOC);

        $alumno->setFoto($actual['foto_nombre'] ?? null);
        $alumno->setCv($actual['cv'] ?? null);

     
        // Guardar nueva FOTO Base64

        if (!empty($data['fotoBase64'])) {

            $img = $data['fotoBase64'];

            // Quitar encabezado base64
            if (strpos($img, "base64,") !== false) {
                $img = explode("base64,", $img)[1];
            }

            $imgData = base64_decode($img);

            if ($imgData === false) {
                throw new Exception("Error al decodificar imagen Base64.");
            }

            // Carpeta destino
            $carpeta = __DIR__ . "/../../public/Imagenes/";
            if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

            $fotoNombre = "alumno" . $alumno->getId() . ".jpg";
            file_put_contents($carpeta . $fotoNombre, $imgData);

            $alumno->setFoto($fotoNombre);
        }

     
        // Guardar nueva FOTO por FILE
    
        if (!empty($_FILES['foto']['tmp_name'])) {

            $carpeta = __DIR__ . "/../../public/Imagenes/";
            if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

            $fotoNombre = "alumno" . $alumno->getId() . ".jpg";
            $ruta = $carpeta . $fotoNombre;

            move_uploaded_file($_FILES['foto']['tmp_name'], $ruta);

            $alumno->setFoto($fotoNombre);
        }

    
        // Guardar CV nuevo si lo subieron
  
        if (!empty($_FILES['cv_pdf']['tmp_name'])) {

            $carpeta = __DIR__ . "/../../public/Documentos/";
            if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

            $cvNombre = "CV" . $alumno->getId() . ".pdf";

            move_uploaded_file($_FILES['cv_pdf']['tmp_name'], $carpeta . $cvNombre);

            $alumno->setCv($cvNombre);
        }


        //  UPDATE en la base de datos
 
        $sql = "UPDATE alumno SET
                nombre = :n,
                apellido1 = :a1,
                apellido2 = :a2,
                tlf = :tlf,
                f_nacimiento = :fn,
                email = :email,
                cv = :cv,
                foto_nombre = :foto
                WHERE id_alumno = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':n'    => $alumno->getNombre(),
            ':a1'   => $alumno->getApellido1(),
            ':a2'   => $alumno->getApellido2(),
            ':tlf'  => $alumno->getTlf(),
            ':fn'   => $alumno->getFNacimiento(),
            ':email'=> $alumno->getEmail(),
            ':cv'   => $alumno->getCv(),
            ':foto' => $alumno->getFoto(),
            ':id'   => $alumno->getId()
        ]);

    
        //  Actualizar ciclo formativo

        if (!empty($data['id_ciclo'])) {
            $this->actualizarAlumnoCiclo($alumno->getId(), $data['id_ciclo']);
        }

    } catch (Exception $e) {
        throw new Exception("Error al actualizar alumno: " . $e->getMessage());
    }
}



    //  Eliminar alumno por objeto o ID
   public function delete(int $id): void {
    try {
        // Buscar el id_user del alumno
        $stmt = $this->db->prepare("SELECT id_user FROM alumno WHERE id_alumno = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            throw new Exception("Alumno no encontrado");
        }

        // Borrar desde la tabla padre (user)
        $stmtUser = $this->db->prepare("DELETE FROM user WHERE id_user = :id_user");
        $stmtUser->execute([':id_user' => $row['id_user']]);

        // Con el DELETE CASCADE, se eliminará automáticamente el alumno
    } catch (Exception $e) {
        throw new Exception("Error al eliminar alumno: " . $e->getMessage());
    }
    }


    // Metodo para obtener alumnos por usuario
    public function findByUserId(int $id_user){
    $sql = "SELECT a.*, u.gmail 
            FROM alumno a
            INNER JOIN user u ON a.id_user = u.id_user
            WHERE a.id_user = :id";
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id_user]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    //Función privada para insertar alumno y ciclo
    private function insertarAlumnoCiclo(int $idAlumno, int $idCiclo): void{
    $sql = "INSERT INTO alumno_ciclo (id_alumno, id_ciclo) VALUES (:a, :c)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':a' => $idAlumno, ':c' => $idCiclo]);
}

private function actualizarAlumnoCiclo(int $idAlumno, int $idCiclo): void
{
    // Eliminar ciclos anteriores
    $sql = "DELETE FROM alumno_ciclo WHERE id_alumno = :a";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':a' => $idAlumno]);

    // Insertar relación nueva
    $this->insertarAlumnoCiclo($idAlumno, $idCiclo);
}


}
