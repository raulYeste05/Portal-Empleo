<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Api\ApiOfertasAlumno;

$api = new ApiOfertasAlumno();
$api->OfertasAction();

