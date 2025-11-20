<?php
namespace App\Controllers;

use League\Plates\Engine;
use App\Services\RegistroUserAlumno;
use App\Repositories\AlumnoRepo;
class AlumnoController {
    private $templates;
    private $alumnoRepo;

    public function __construct() {
        $this->templates = new Engine('../templates');
        $this->alumnoRepo = new AlumnoRepo();
    }

    public function registroUser() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $servicio = new RegistroUserAlumno();
            $servicio->registrar($_POST);
            header("Location: ?page=login");
            exit;
        } catch (Exception $e) {
            echo "<p style='color:red'>Error: {$e->getMessage()}</p>";
        }
    } else {
        echo $this->templates->render('PaginasAdmin/registroUser');
    }
    
}
    public function listaAlumnos() {
        $alumnos = $this->alumnoRepo->findAll();
        echo $this->templates->render('PaginasAdmin/admin/listaAlumnos', ['alumnos' => $alumnos]);
    }

}
