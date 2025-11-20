<?php

namespace App\Api;

use App\Helpers\Session;
use App\Repositories\AlumnoRepo;


//Sirve para editar el peril del alumno dentro de su panel 
class ApiEditarAlumno {

    public function editarPerfil() {
        Session::start();

        if (!Session::get('usuario') || Session::get('rol') != 2) {
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $repo = new AlumnoRepo();

        $id = Session::get('alumno')['id_alumno'];

        $repo->update([
            'id_alumno' => $id,
            'nombre' => $_POST['nombre'],
            'apellido1' => $_POST['apellido1'],
            'apellido2' => $_POST['apellido2'],
            'tlf' => $_POST['tlf'],
            'f_nacimiento' => $_POST['f_nacimiento'],
        ]);

        // Actualizar sesión con los nuevos datos
        $_SESSION['alumno'] = array_merge($_SESSION['alumno'], [
            'nombre' => $_POST['nombre'],
            'apellido1' => $_POST['apellido1'],
            'apellido2' => $_POST['apellido2'],
            'tlf' => $_POST['tlf'],
            'f_nacimiento' => $_POST['f_nacimiento'],
        ]);

        echo json_encode(['mensaje' => 'Perfil actualizado correctamente']);
    }
}
