<?php
namespace App\Controllers;

use League\Plates\Engine;
use App\Services\RegistroUserAlumno;
use App\Services\RegistroUserEmpresa;
use App\Repositories\FamiliaCicloRepo;
use App\Helpers\Validator;
use Exception;

class RegistroController {
    private $templates;
    private $servicioAlumno;
    private $servicioEmpresa;
    private $familiaCicloRepo;

    public function __construct() {
        $this->templates = new Engine('../templates');
        $this->servicioAlumno = new RegistroUserAlumno();
        $this->servicioEmpresa = new RegistroUserEmpresa();
        $this->familiaCicloRepo = new FamiliaCicloRepo();
    }

    public function registroUser() {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                        $validado = true;
            $errores = [];

            
            // Validaciones comunes

            if (!Validator::email($_POST['gmail'] ?? '')) {
                $validado = false;
                $errores[] = "El correo electrónico no es válido.";
            }

            if (empty($_POST['password'])) {
                $validado = false;
                $errores[] = "La contraseña es obligatoria.";
            }

            $rol = $_POST['rol'] ?? '';

            if ($rol !== 'Alumno' && $rol !== 'Empresa') {
                $validado = false;
                $errores[] = "Debes seleccionar un rol válido.";
            }

            // Validaciones alumno

            if ($rol === 'Alumno') {

                if (!Validator::soloLetras($_POST['nombre'] ?? '')) {
                    $validado = false;
                    $errores[] = "El nombre del alumno es obligatorio y solo puede contener letras.";
                }

                if (!Validator::soloLetras($_POST['apellido1'] ?? '')) {
                    $validado = false;
                    $errores[] = "El primer apellido es obligatorio y solo puede contener letras.";
                }

                if (!Validator::telefono($_POST['tlf'] ?? '')) {
                    $validado = false;
                    $errores[] = "El teléfono debe tener 9 dígitos.";
                }
            }

       
            // validaciones empresa

            if ($rol === 'Empresa') {

                if (!Validator::soloLetras($_POST['nombre_empresa'] ?? '')) {
                    $validado = false;
                    $errores[] = "El nombre de la empresa es obligatorio y solo puede contener letras.";
                }

                if (!Validator::email($_POST['correo_oficial'] ?? '')) {
                    $validado = false;
                    $errores[] = "El correo oficial no es válido.";
                }
            }


            // Si hay errores
     
            if (!$validado) {
                $familiasConCiclos = $this->familiaCicloRepo->findAllWithCiclos();

                echo $this->templates->render('PaginasAdmin/registroUser', [
                    'errores' => $errores,
                    'familiasConCiclos' => $familiasConCiclos
                ]);
                return;
            }

   
            // Si todo es correcto → registrar


            try {
                $rol = $_POST['rol'] ?? '';

                if ($rol === 'Alumno') {
                    $this->servicioAlumno->registrar($_POST);
                } elseif ($rol === 'Empresa') {
                    $this->servicioEmpresa->registrar($_POST);
                } else {
                    throw new Exception("Rol no válido");
                }

                header("Location: ?page=login");
                exit;

            } catch (Exception $e) {
                $familiasConCiclos = $this->familiaCicloRepo->findAllWithCiclos();

                echo $this->templates->render('PaginasAdmin/registroUser', [
                    'mensaje' => 'Error: ' . $e->getMessage(),
                    'familiasConCiclos' => $familiasConCiclos
                ]);
            }
        } else {
            // Carga inicial del formulario
            $familiasConCiclos = $this->familiaCicloRepo->findAllWithCiclos();

            echo $this->templates->render('PaginasAdmin/registroUser', [
                'familiasConCiclos' => $familiasConCiclos
            ]);
        }
    }
}
