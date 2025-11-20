<?php
namespace App\Api;

use App\Repositories\AlumnoRepo;
use App\Services\RegistroUserAlumno;
use App\Services\CargaMasivaAlumnos;
use App\Services\GuardaFicheros;
use App\Helpers\Security;
use App\Repositories\DataBaseConnection;
use Exception;

class ApiAlumnos
{
    public function peticiones(){
        header('Content-Type: application/json');
        
        // Autorización verificar el token

        $headers = getallheaders();
        $token = str_replace('Bearer ', '', $headers['Authorization'] ?? '');

        $pdo = (new DataBaseConnection())->getConnection();
        $idUser = Security::verifyToken($pdo, $token);

        if (!$idUser) {
            http_response_code(401);
            echo json_encode(['error' => 'Token inválido o no autorizado']);
            return;
        }
        $method = $_SERVER['REQUEST_METHOD'];

        //   SWITCH PRINCIPAL

        try {
            switch ($method) {
        
                //GET para mostrar contenido
                case 'GET':
                    $repo = new AlumnoRepo();
                    $data = $repo->findAll();   
                    echo json_encode($data);     
                    break;

          
                //POST para enviar contenido
    
                case 'POST':

                        if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "multipart/form-data") !== false) {
                            $data = $_POST;
                        } else {
                            $data = json_decode(file_get_contents("php://input"), true);
                        }

                        if ($data === null) {
                            http_response_code(400);
                            echo json_encode(["error" => "No se recibieron datos válidos"]);
                            break;
                        }

                            //  CARGA MASIVA 
                                if (isset($data['tipo']) && $data['tipo'] === 'masiva') {

                                    if (empty($data['alumnos'])) {
                                        http_response_code(400);
                                        echo json_encode(["error" => "No se enviaron alumnos en la carga masiva"]);
                                        break;
                                    }

                                    $servicio = new CargaMasivaAlumnos();
                                    $insertados = $servicio->procesar($data['alumnos']);

                                    http_response_code(201);
                                    echo json_encode([
                                        'status' => "Carga masiva completada. Insertados: $insertados"
                                    ]);
                                    break; // ← IMPORTANTE
                                }

                        // Registrar alumno (nuevo o editar)
                        $registro = new RegistroUserAlumno();
                        $idAlumno = $registro->registrar($data);

                        echo json_encode(['status' => 'Alumno guardado correctamente']);
                        break;

              
                //DELETE
            
                case 'DELETE':

                    if (!isset($_GET['id'])) {
                        http_response_code(400);
                        echo json_encode(['error' => 'ID requerido']);
                        break;
                    }

                    $id = intval($_GET['id']);
                    $repo = new AlumnoRepo();
                    $repo->delete($id);

                    http_response_code(204);
                    break;

                default:
                    http_response_code(405);
                    echo json_encode(['error' => 'Método no permitido']);
            }

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'error' => 'Error interno',
                'detalle' => $e->getMessage()
            ]);
        }
    }
}
