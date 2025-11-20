<?php
namespace App\Services;

use App\Repositories\DataBaseConnection;
use App\Repositories\UserRepo;
use App\Repositories\AlumnoRepo;
use Exception;

class CargaMasivaAlumnos {
    
    private $db;
    private $userRepo;
    private $alumnoRepo;

    public function __construct() {
        $this->db = (new DataBaseConnection())->getConnection();
        $this->userRepo = new UserRepo();
        $this->alumnoRepo = new AlumnoRepo();
    }

    //Procesa la carga masiva de alumnos desde un fichero(CSV)
     
    public function procesar(array $alumnos): int {

        $insertados = 0;

        foreach ($alumnos as $alu) {
            try {

                //  Validar gmail
                if (empty($alu['gmail'])) {
                    error_log("Carga masiva: fila sin gmail, omitida.");
                    continue;
                }

                //  Comprobar existencia en BD
                $stmt = $this->db->prepare("SELECT id_user FROM user WHERE gmail = :g");
                $stmt->execute([':g' => $alu['gmail']]);

                if ($stmt->fetch()) {
                    error_log("Carga masiva: {$alu['gmail']} ya existe, omitido.");
                    continue;
                }

                //  Crear usuario (con hash)
               
                $id_user = $this->userRepo->insert([
                    'gmail' => $alu['gmail'],
                    'password' => '1234',            // userRepo aplica password_hash()
                    'id_rol' => 2                    // rol alumno fijo
                ]);

                //  Crear alumno
                // Normalizamos campos del CSV → BD
                $dataAlumno = [
                    'nombre'        => $alu['nombre']        ?? null,
                    'apellido1'     => $alu['apellido1']     ?? null,
                    'apellido2'     => $alu['apellido2']     ?? null,
                    'tlf'           => $alu['tlf']           ?? null,
                    'f_nacimiento'  => $alu['f_nacimiento']  ?? null,
                    'email'         => $alu['email']         ?? null,
                    'id_ciclo'      => $alu['id_ciclo']      ?? null
                ];

                // Insertar alumno SIN pdf ni foto
                $idAlumno = $this->alumnoRepo->insertarNuevo($dataAlumno, $id_user);

                $insertados++;

            } catch (Exception $e) {
                error_log("Error carga masiva ({$alu['gmail']}): " . $e->getMessage());
            }
        }

        return $insertados;
    }
}
