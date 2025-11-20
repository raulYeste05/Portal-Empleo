<?php

namespace App\Api;

use App\Helpers\Session;
use App\Repositories\OfertaRepo;
use App\Repositories\AlumnoRepo;
use App\Services\EmailService;


use Exception;

class ApiOfertasAlumno {

    private $ofertaRepo;
    private $alumnoRepo;

    public function __construct() {
        Session::start();
        $this->ofertaRepo = new OfertaRepo();
        $this->alumnoRepo = new AlumnoRepo();
    }

    public function OfertasAction() {

        header("Content-Type: application/json; charset=UTF-8");
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {

            case 'GET':

                if (!Session::get('usuario') || Session::get('rol') != 2) {
                    http_response_code(401);
                    echo json_encode(['error' => 'No autorizado']);
                    return;
                }

                $id_user = Session::get('usuario')['id_user'];
                $alumno = $this->alumnoRepo->findByUserId($id_user);

                if (!$alumno) {
                    echo json_encode([]);
                    return;
                }

                $id_alumno = $alumno['id_alumno'];

                // Filtros para buscar en ofertas
                $fEmpresa = $_GET['empresa'] ?? '';
                $fCiclo   = $_GET['ciclo'] ?? '';
                $fDesde   = $_GET['desde'] ?? '';
                $fHasta   = $_GET['hasta'] ?? '';

                // Mostrar ofertas a las que ya está inscrito
                if (isset($_GET['misOfertas'])) {
                    $result = $this->ofertaRepo->findOfertasByAlumno($id_alumno);
                    echo json_encode($result);
                    return;
                }

                // Si hay filtros → usar método filtrado
                if ($fEmpresa !== '' || $fCiclo !== '' || $fDesde !== '' || $fHasta !== '') {
                    $result = $this->ofertaRepo->findOfertasFiltradas(
                        $id_alumno,
                        $fEmpresa,
                        $fCiclo,
                        $fDesde,
                        $fHasta
                    );
                    echo json_encode($result);
                    return;
                }

                // Sin filtros → recomendadas por ciclos
                $result = $this->ofertaRepo->findOfertasRecomendadas($id_alumno);
                echo json_encode($result);
                return;



            case 'POST':

                if (!Session::get('usuario') || Session::get('rol') != 2) {
                    http_response_code(401);
                    echo json_encode(['error' => 'No autorizado']);
                    exit;
                }

                $body = json_decode(file_get_contents("php://input"), true);

                if (empty($body['id_oferta'])) {
                    echo json_encode(['error' => 'Falta id_oferta']);
                    exit;
                }

                $id_alumno = Session::get('usuario')['id_alumno'];
                $id_oferta = (int)$body['id_oferta'];

                try {    
                    // Guardar postulación
                    $this->ofertaRepo->postularAlumno($id_alumno, $id_oferta);

                    //  Obtener alumno
                    $alumno = $this->alumnoRepo->findById($id_alumno);

                    //  Obtener oferta con email real de empresa
                    $oferta = $this->ofertaRepo->findByIdAsArray($id_oferta);
                    $empresaEmail = $ofertaArray['email_empresa'] ?? null;
                    error_log("DEBUG empresaEmail = " . ($empresaEmail ?? "NULL"));

                    if ($empresaEmail) {

                        // Crear servicio para enviarlo a traves de MailHog
                        $mail = new EmailService();

                        // Construir plantilla
                        $mensajeHtml = $mail->plantillaPostulacion($alumno, $oferta);
                        
                        // Enviar correo
                        $mail->enviarCorreo(
                            $empresaEmail,
                            "Nueva postulación recibida." ,
                            $mensajeHtml
                        );
                    }

                    echo json_encode(['mensaje' => '¡Postulación realizada con éxito!']);

                } catch (Exception $e) {
                    echo json_encode(['error' => $e->getMessage()]);
                }
                return;



            default:
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido']);
        }
    }
}
