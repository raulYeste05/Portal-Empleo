<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\EmailService;

$mail = new EmailService();

$resultado = $mail->enviarCorreo(
    "prueba@correo.com",
    "Correo de prueba",
    "<h2>Este es un correo de prueba</h2><p>Funciona MailHog 🎉</p>"
);

echo $resultado ? "Correo enviado" : "Fallo al enviar";
