<?php
namespace App\Controllers;

use League\Plates\Engine;
use App\Repositories\OfertaRepo;
use App\Repositories\CicloRepo;
use App\Models\Oferta;
use App\Models\CicloFormativo;
use App\Helpers\Session;
use Exception;

class OfertaController {
    private $templates;
    private $repo;

    public function __construct() {
        $this->templates = new Engine('../templates');
        $this->repo = new OfertaRepo();
    }

  
    // Listar ofertas empresa
    
    public function listarOfertasEmpresa() {
        Session::start();

        if (Session::get('rol') != 3) {
            header("Location: ?page=login");
            exit;
        }

        $empresa = Session::get('usuario');
        $id_empresa = $empresa['id_empresa'] ?? null;

        if (!$id_empresa) {
            echo "Error: no se encontró el ID de empresa en la sesión.";
            return;
        }

        try {
            $ofertas = $this->repo->findByEmpresaId($id_empresa);

            echo $this->templates->render('PaginasEmpresa/OfertasEmpresa', [
                'ofertas' => $ofertas
            ]);
        } catch (Exception $e) {
            echo "Error al listar ofertas: {$e->getMessage()}";
        }
    }


    
    // Crear nueva oferta
    
    public function nuevaOferta() {
        Session::start();

        if (Session::get('rol') != 3) {
            header("Location: ?page=login");
            exit;
        }

        // Obtener ciclos como arrays
        $cicloRepo = new CicloRepo();
        $ciclosRaw = $cicloRepo->findAll();

        // Convertir cada ciclo en un objeto CicloFormativo
        $ciclos = array_map(fn($c) => new CicloFormativo($c), $ciclosRaw);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $empresa = Session::get('usuario');
                $id_empresa = $empresa['id_empresa'];

                // Crear objeto oferta
                $oferta = new Oferta([
                    'descripcion' => $_POST['descripcion'] ?? '',
                    'fecha_inicio' => $_POST['fecha_inicio'] ?? null,
                    'fecha_fin' => $_POST['fecha_fin'] ?? null,
                    'activa' => 1,
                    'id_empresa' => $id_empresa
                ]);

                $id_oferta = $this->repo->insert($oferta);

                // Guardar ciclos seleccionados
                if (!empty($_POST['ciclos'])) {
                    $this->repo->vincularCiclos($id_oferta, $_POST['ciclos']);
                }

                header("Location: ?page=ofertasEmpresa");
                exit;

            } catch (Exception $e) {
                echo "Error al crear la oferta: {$e->getMessage()}";
            }
        }

        // Mostrar formulario
        echo $this->templates->render('PaginasEmpresa/NuevaOferta', [
            'ciclos' => $ciclos
        ]);
    }


   
    // Editar oferta existente
    
    public function editarOferta() {
        Session::start();

        if (Session::get('rol') != 3) {
            header("Location: ?page=login");
            exit;
        }

        $cicloRepo = new CicloRepo();
        $ciclosRaw = $cicloRepo->findAll();
        $ciclos = array_map(fn($c) => new CicloFormativo($c), $ciclosRaw);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $oferta = new Oferta($_POST);

                $this->repo->update($oferta);

                $this->repo->actualizarCiclos(
                    $oferta->getIdOferta(),
                    $_POST['ciclos'] ?? []
                );

                header("Location: ?page=ofertasEmpresa");
                exit;

            } catch (Exception $e) {
                echo "Error al actualizar oferta: {$e->getMessage()}";
            }
        }

        // GET — cargar datos
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "ID de oferta no válido.";
            return;
        }

        $oferta = $this->repo->findById($id);
        $ciclosSeleccionados = $this->repo->findCiclosByOferta($id);

        echo $this->templates->render('PaginasEmpresa/EditarOferta', [
            'oferta' => $oferta,
            'ciclos' => $ciclos,
            'ciclosSeleccionados' => $ciclosSeleccionados
        ]);
    }


 
    // eliminar oferta
    
    public function eliminarOferta() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo "ID no válido.";
            return;
        }

        try {
            $this->repo->delete($id);

            header("Location: ?page=ofertasEmpresa");
            exit;

        } catch (Exception $e) {
            echo "Error al eliminar oferta: {$e->getMessage()}";
        }
    }


  
    // Ver alumnos interesados
    
    public function verInteresados() {
        Session::start();

        if (Session::get('rol') != 3) {
            header("Location: ?page=login");
            exit;
        }

        $id_oferta = $_GET['id'] ?? null;

        if (!$id_oferta) {
            echo "ID de oferta no válido.";
            return;
        }

        try {
            $alumnos = $this->repo->getAlumnosInteresados($id_oferta);

            echo $this->templates->render('PaginasEmpresa/AlumnosInteresados', [
                'alumnos' => $alumnos
            ]);

        } catch (Exception $e) {
            echo "Error al obtener alumnos interesados: {$e->getMessage()}";
        }
    }
}
