<?php
namespace App\Api;

use App\Helpers\Session;
use App\Helpers\Security;
use App\Repositories\DataBaseConnection;
use App\Repositories\TokenRepo;
use App\Repositories\AlumnoRepo;
use App\Repositories\EmpresaRepo;
use App\Services\EmailService;
use Exception;

Session::start();

class ApiLogin {
    protected $userRepo;
    protected $templates;

    public function __construct($userRepo, $templates) {
        $this->userRepo = $userRepo;
        $this->templates = $templates;
    }

    public function loginAction() {
        $email = $_POST['gmail'] ?? '';
        $password = $_POST['password'] ?? '';

        try {
            // Buscar usuario por email
            $user = $this->userRepo->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                Session::start();
                Session::set('usuario', $user);
                Session::set('rol', $user['id_rol']);

                //  CORREO PRIMER LOGIN (MailHog) 
                if ($user['primer_login'] == 1) {

                    $mail = new EmailService();
                    $html = $mail->plantillaPrimerLogin($user['gmail']);

                    $mail->enviarCorreo(
                        $user['gmail'],
                        "Primer inicio de sesión en Portal Empleo",
                        $html
                    );

                    // Marcar como ya encontrado
                    $this->userRepo->marcarPrimerLogin($user['id_user']);
                }
                

                //  Crear token de sesión
                $repoToken = new TokenRepo();
                $token = Security::generateToken();
                Session::set('token', $token);
                $repoToken->guardarToken($user['id_user'], $token);

                //  Cargar información adicional según el rol
                switch ($user['id_rol']) {
                    case 1: // ADMIN
                        header("Location: ?page=panelAdmin");
                        exit;

                    case 2: // ALUMNO
                        $alumnoRepo = new AlumnoRepo();
                        $alumno = $alumnoRepo->findByUserId($user['id_user']);

                        if ($alumno) {
                            // Fusionar la info del user + alumno en la sesión
                            Session::set('usuario', array_merge($user, $alumno));
                        }

                        header("Location: ?page=panelAlumno");
                        exit;

                    case 3: //  EMPRESA
                        $empresaRepo = new EmpresaRepo();
                        $empresa = $empresaRepo->findByUserId($user['id_user']);

                        if ($empresa) {
                            // Fusionar la info del user + empresa en la sesión
                            Session::set('usuario', array_merge($user, $empresa));
                        }

                        header("Location: ?page=panelEmpresa");
                        exit;

                    default:
                        throw new Exception("Rol no reconocido.");
                }
            }
            header("Location: ?page=login&error=1");
            exit;

        } catch (Exception $e) {
            echo "<p style='color:red;text-align:center;margin-top:20px;'>Error: {$e->getMessage()}</p>";
        }
    }

    public function generarToken() {
        header('Content-Type: application/json');
        Session::start();

        try {
            if (!Session::get('usuario')) {
                http_response_code(401);
                echo json_encode(['error' => 'Usuario no autenticado']);
                return;
            }

            $repoToken = new TokenRepo();
            $token = Security::generateToken();
            $repoToken->guardarToken(Session::get('usuario')['id_user'], $token);
            Session::set('token', $token);

            echo json_encode(['token' => $token]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
