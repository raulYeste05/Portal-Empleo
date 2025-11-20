<?php
//Tiene que estar en public para que se pueda ver desde el navegador 

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Repositories\AlumnoRepo;
use App\Repositories\EmpresaRepo;
use App\Services\EmailService;
use App\Helpers\Session;

Session::start();

if (!Session::get('usuario') || Session::get('rol') != 3) {
    http_response_code(401);
    exit("No autorizado");
}

$id_alumno = $_GET['id_alumno'] ?? null;
$archivo   = $_GET['cv'] ?? null;

if (!$id_alumno || !$archivo) {
    exit("Faltan parámetros");
}

// Registrar quién lo vio
$db = (new App\Repositories\DatabaseConnection())->getConnection();
$stmt = $db->prepare("INSERT INTO historial_cv_visto (id_alumno, id_empresa) VALUES (:ida, :ide)");
$stmt->execute([
    'ida' => $id_alumno,
    'ide' => Session::get('usuario')['id_empresa']
]);

// Obtener alumno
$alumnoRepo = new AlumnoRepo();
$alumno = $alumnoRepo->findById($id_alumno);

// Obtener empresa (para nombre)
$empresaRepo = new EmpresaRepo();
$empresa = $empresaRepo->findById(Session::get('usuario')['id_empresa']);

// Enviar email usando EmailService
$mail = new EmailService();
$mensajeHtml = $mail->plantillaCVVisto($alumno, $empresa->getNombreEmpresa());
$mail->enviarCorreo($alumno->getGmailUser(), "Tu CV ha sido visto", $mensajeHtml);

// Redirigir al PDF
header("Location: /Documentos/" . $archivo);
exit;
