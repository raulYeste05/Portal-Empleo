<?php
namespace App\Services;

use App\Repositories\UserRepo;
use App\Repositories\AlumnoRepo;
use Exception;
use App\Services\EmailService;

class RegistroUserAlumno
{
    public function registrar(array $data)
    {
        try {
            //Modo editar del alumno
            if (!empty($data['id_alumno'])) {
                $repoAlumno = new AlumnoRepo();
                $repoAlumno->update($data);   
                return $data['id_alumno'];
            }
           
            // Modo nuevo registro

            if (empty($data['gmail']) || empty($data['password'])) {
                throw new Exception("Faltan gmail o password para registrar usuario.");
            }

            // Crear usuario en tabla user
            $repoUser = new UserRepo();
            $id_user = $repoUser->insert([
                'gmail' => $data['gmail'],
                'password' => $data['password'],
                'id_rol' => 2   // ← ROL FIJO DEL ALUMNO
            ]);


            // Crear alumno en tabla alumno
            $repoAlumno = new AlumnoRepo();
            $id_alumno = $repoAlumno->insertarNuevo($data, $id_user);

            // Enviar correos de bienvenida
            $mail = new EmailService();
            $html = $mail->plantillaBienvenida($data['nombre'] ?? $data['gmail']);
            $mail->enviarCorreo($data['gmail'], "Bienvenido a Portal Empleo", $html);

            return $id_alumno;


        } catch (Exception $e) {
            throw new Exception("Error al registrar alumno: " . $e->getMessage());
        }
    }
}
