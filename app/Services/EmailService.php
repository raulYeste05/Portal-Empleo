<?php
namespace App\Services;

use App\Models\Alumno;

class EmailService {

    public function enviarCorreo($para, $asunto, $mensajeHtml) {

        $cabeceras  = "MIME-Version: 1.0\r\n";
        $cabeceras .= "Content-type:text/html;charset=UTF-8\r\n";
        $cabeceras .= "From: Portal Empleo <no-reply@portalempleo.com>\r\n";

        return mail($para, $asunto, $mensajeHtml, $cabeceras);
    }

    public function plantillaBienvenida($nombre)
    {
        return "
        <h2> ¡Bienvenido/a, $nombre!</h2>
        <p>Tu registro en <b>Portal Empleo</b> se ha completado con éxito.</p>
        <p>Ya puedes iniciar sesión y completar tu perfil.</p>
        <hr>
        <p style='font-size:12px;color:#888'>Este correo fue enviado automáticamente.</p>
        ";
    }

    public function plantillaPrimerLogin($nombre)
    {
        return "
        <h2> Hola $nombre</h2>
        <p>Esta es tu primera vez iniciando sesión en Portal Empleo.</p>
        <p>Te damos la bienvenida oficialmente.</p>
        <hr>
        <p style='font-size:12px;color:#888'>Este correo fue enviado automáticamente.</p>
        ";
    }


   public function plantillaPostulacion(Alumno $alumno, array $oferta){
    
    $ciclos = $alumno->getCiclos() ?: "Sin ciclos asociados";

    return "
        <h2> Nueva postulación recibida</h2>

        <p>Un alumno se ha postulado a tu oferta.</p>

        <h3> Datos del alumno:</h3>
        <p><b>Nombre:</b> {$alumno->getNombre()} {$alumno->getApellido1()} {$alumno->getApellido2()}</p>
        <p><b>Email:</b> {$alumno->getGmailUser()}</p>
        <p><b>Ciclos:</b> {$ciclos}</p>

        <h3> Oferta:</h3>
        <p><b>Descripción:</b> {$oferta['descripcion']}</p>

        <hr>
        <p style='font-size:12px;color:#888'>
            Este correo fue enviado automáticamente por Portal Empleo.
        </p>
    ";
}

public function plantillaCVVisto(Alumno $alumno, string $nombreEmpresa){
    return "
        <h2>📄 Tu CV ha sido visto</h2>

        <p>La empresa <b>$nombreEmpresa</b> ha revisado tu currículum.</p>

        <p>Tu candidatura sigue en proceso. Te avisaremos si hay más novedades.</p>

        <hr>
        <p style='font-size:12px;color:#888'>
            Este correo fue enviado automáticamente por Portal Empleo.
        </p>
    ";
}



}
