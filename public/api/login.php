<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Api\ApiLogin;
use App\Repositories\UserRepo;
use League\Plates\Engine;

// Crear dependencias REALES
$userRepo  = new UserRepo();
$templates = new Engine(__DIR__ . '/../../templates');

// Crear instancia
$api = new ApiLogin($userRepo, $templates);

// Seleccionar la acción
$mode = $_GET['mode'] ?? '';

switch ($mode) {

    case 'getToken':
        $api->generarToken();
        break;

    case 'login':
    default:
        $api->loginAction();
        break;
}
