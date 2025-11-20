<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Repositories\CicloRepo;

header("Content-Type: application/json; charset=UTF-8");

$cicloRepo = new CicloRepo();
$ciclos = $cicloRepo->findAll();

echo json_encode($ciclos);
