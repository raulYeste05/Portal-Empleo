<?php
namespace App\Controllers;

use League\Plates\Engine;

class HomeController
{
    private $templates;

    public function __construct() {
        $this->templates = new Engine('../templates');
    }

    public function index()
    {
        echo $this->templates->render('home');
    }

    public function login()
    {
        $error = $_GET['error'] ?? null;
        echo $this->templates->render('login', ['error' => $error]);

    }

    public function listaAlumnos() {
        echo $this->templates->render('PaginasAdmin/listaAlumnos');
    }
}
