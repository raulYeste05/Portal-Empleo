<?php
namespace App\Controllers;

use League\Plates\Engine;
use Exception;
use App\Repositories\EmpresaRepo;
use App\Models\Empresa;
use App\Repositories\UserRepo;

class EmpresaController {
    private $templates;
    private $repo;
    public function __construct() {
        $this->templates = new Engine('../templates');
        $this->repo = new EmpresaRepo();
    }

   public function listaEmpresas() {
    try {
        
        $porPagina = 5;
        $pagina = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $offset = ($pagina - 1) * $porPagina;

        $busqueda = $_GET['busqueda'] ?? null;
        $orden = $_GET['orden'] ?? null;

        $repo = new EmpresaRepo();

        // Si hay búsqueda o filtro, usamos buscarYOrdenar
        if (!empty($busqueda) || !empty($orden)) {
            $empresas = $repo->buscarYOrdenar($busqueda, $orden);
            $totalEmpresas = count($empresas);
        } else {
            $empresas = $repo->findPaginated($porPagina, $offset);
            $totalEmpresas = $repo->countAll();
        }

        //  Asegurar que todos son objetos Empresa (por si acaso algún método devolvió arrays)
        $empresas = array_map(function($e) {
            return $e instanceof Empresa ? $e : new Empresa($e);
        }, $empresas);

        $totalPaginas = ceil($totalEmpresas / $porPagina);

        echo $this->templates->render('PaginasAdmin/ListaEmpresas', [
            'empresas' => $empresas,
            'busqueda' => $busqueda,
            'orden' => $orden,
            'pagina' => $pagina,
            'totalPaginas' => $totalPaginas
        ]);
    } catch (Exception $e) {
        echo "<p style='color:red'>Error al listar empresas: {$e->getMessage()}</p>";
    }
    }


    public function nuevaEmpresa() {
    $repo = new EmpresaRepo();
    $userRepo = new UserRepo();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            //  Crear el usuario asociado a la empresa
            $idUser = $userRepo->insert([
                'gmail' => $_POST['gmail'],
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'id_rol' => 3   // Rol empresa
            ]);

            //  Crear el objeto Empresa con los datos del formulario
            $empresa = new Empresa($_POST);
            $empresa->setIdUser($idUser);   // Enlaza user con empresa

            //  Guardar empresa en la base de datos
            $repo->insert($empresa);

            //  Redirigir a la lista de empresas
            header("Location: ?page=listaEmpresas");
            exit;

        } catch (Exception $e) {
            echo "<p style='color:red'>Error al insertar empresa: {$e->getMessage()}</p>";
        }
    } else {
        // Mostrar formulario
        echo $this->templates->render('PaginasAdmin/nuevaEmpresa');
    }
    }




    //  EDITAR EMPRESA
    public function editarEmpresa() {
        $repo = new EmpresaRepo();

        // Si es POST, actualiza
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $empresa = new Empresa($_POST);
                $repo->update($empresa);
                header("Location: ?page=listaEmpresas");
                exit;
            } catch (Exception $e) {
                echo "<p style='color:red'>Error al actualizar: {$e->getMessage()}</p>";
            }
        } 
        // Si es GET, muestra formulario con los datos existentes
        else {
            $id = $_GET['id'] ?? null;
            if (!$id) {
                echo "<p style='color:red'>ID de empresa no válido.</p>";
                return;
            }

            $empresa = $repo->findById($id);
            echo $this->templates->render('PaginasAdmin/editarEmpresa', ['empresa' => $empresa]);
        }
    }

    //  ELIMINAR EMPRESA
    public function eliminarEmpresa() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "<p style='color:red'>ID no válido.</p>";
            return;
        }

        try {
            $repo = new EmpresaRepo();
            $repo->delete($id);
            header("Location: ?page=listaEmpresas");
            exit;
        } catch (Exception $e) {
            echo "<p style='color:red'>Error al eliminar: {$e->getMessage()}</p>";
        }
    }

    public function panelEmpresa() {
    echo $this->templates->render('PaginasEmpresa/PanelEmpresa');
    }

    public function perfilEmpresa() {
        echo $this->templates->render('PaginasEmpresa/PerfilEmpresa');
    }

}
