<?php

namespace App\Helpers;

class Validator
{
    //Comprueba que el valor sea un email válido.
    public static function email($valor)
    {
        return filter_var($valor, FILTER_VALIDATE_EMAIL);
    }

    //Comprueba que el texto solo tenga letras y espacios.
    public static function soloLetras($valor)
    {
        return preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', trim($valor));
    }

    //Comprueba que el valor sea un teléfono español de 9 dígitos.
    public static function telefono($valor)
    {
        return preg_match('/^[0-9]{9}$/', $valor);
    }
}
