<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Api\ApiEditarAlumno;

$api = new ApiEditarAlumno();
$api->editarPerfil();
