<?php

//Leer la session y escribir la sesion

namespace App\Helpers;

class Session {
    //Para comprobare si no esta iniciada
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) session_start();
    }
    //Guarda el valor en la session
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    //Devuelve el valor de la session
    public static function get($key) {
        return $_SESSION[$key] ?? null;
    }

    public static function destroy() {
        session_start();
        session_destroy();
    }
}

