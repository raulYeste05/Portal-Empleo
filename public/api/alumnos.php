
<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Api\ApiAlumnos;

$api = new ApiAlumnos();
$api->peticiones();

