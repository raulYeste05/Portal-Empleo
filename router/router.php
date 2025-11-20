<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Helpers\Session;
use App\Controllers\EmpresaController;
use App\Controllers\HomeController;
use App\Controllers\RegistroController;
use App\Repositories\UserRepo; 
use League\Plates\Engine;
use App\Controllers\OfertaController;


Session::start();

// Instanciar controladores
$homeController = new HomeController();
$registroController = new RegistroController();
$empresaController = new EmpresaController();
$templates = new Engine('../templates');
$userRepo = new UserRepo();
$ofertaController = new OfertaController();

// Detectar página
$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'login':
        $homeController->login();
        break;

    case 'loginAction':
        $apiLogin = new \App\Api\ApiLogin($userRepo, $templates);
        $apiLogin->loginAction();
        exit;

    case 'getToken':
        $apiLogin = new \App\Api\ApiLogin($userRepo, $templates);
        $apiLogin->generarToken();
        exit;
    

    case 'panelAdmin':
        echo $templates->render('PaginasAdmin/PanelAdmin');
        break;


    case 'registroUser':
        $registroController->registroUser();
        break;

    case 'listaAlumnos':
    case 'listaEmpresas':
        // solo admin
        if (Session::get('rol') == 1) {
            if ($page == 'listaAlumnos') {
                $homeController->listaAlumnos();
            } else {
                $empresaController->listaEmpresas();
            }
        } else {
            header("Location: ?page=login");
            exit;
        }
        break;

    case 'editarEmpresa':
        $empresaController->editarEmpresa();
        break;

    case 'nuevaEmpresa':
        $empresaController->nuevaEmpresa();
        break;

    case 'eliminarEmpresa':
        $empresaController->eliminarEmpresa();
        break;

    case 'panelAlumno':
    if (Session::get('rol') == 2) {
        echo $templates->render('PaginasAlumno/PanelAlumno');
    } else {
        header("Location: ?page=login");
    }
    break;

    case 'perfilAlumno':
    if (Session::get('rol') == 2) {

        $alumnoRepo = new \App\Repositories\AlumnoRepo();
        $id_user = Session::get('usuario')['id_user'];

        //  Cargar siempre los datos completos del alumno
        $alumno = $alumnoRepo->findByUserId($id_user);

        // Guardarlo en sesión
        Session::set('alumno', $alumno);

        echo $templates->render('PaginasAlumno/PerfilAlumno', [
            'alumno' => $alumno
        ]);
    } else {
        header("Location: ?page=login");
    }
    break;



    case 'panelEmpresa':
    $empresaController->panelEmpresa();
    break;

    case 'perfilEmpresa':
        $empresaController->perfilEmpresa();
        break;

    case 'ofertasEmpresa':
    $ofertaController->listarOfertasEmpresa();
    break;

    case 'nuevaOferta':
        $ofertaController->nuevaOferta();
        break;

    case 'editarOferta':
        $ofertaController->editarOferta();
        break;

    case 'eliminarOferta':
        $ofertaController->eliminarOferta();
        break;

    case 'verInteresados':
        $ofertaController->verInteresados();
        break;

    case 'ofertasAlumno':
    if (Session::get('rol') == 2) {
        echo $templates->render('PaginasAlumno/OfertasAlumno');
    } else {
        header("Location: ?page=login");
    }
    break;

    default:
        $homeController->index();
        break;
}

