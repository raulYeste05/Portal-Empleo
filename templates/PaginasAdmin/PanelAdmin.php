<?php
use App\Helpers\Session;

Session::start();

if (!Session::get('usuario') || Session::get('rol') != 1) {
    header("Location: ?page=login");
    exit;
}
?>

<?php $this->layout('PaginasAdmin/LayoutAdmin', ['title' => 'Panel Admin']) ?>

<?php $this->start('contenido') ?>

<h1>Bienvenido, <?= htmlspecialchars(Session::get('usuario')['gmail']) ?></h1>

<section class="panel-opciones">

    <a href="?page=listaAlumnos" class="card-admin">
        <h3>👥 Alumnos</h3>
        <p>Gestionar alumnos del sistema</p>
    </a>

    <a href="?page=listaEmpresas" class="card-admin">
        <h3>🏢 Empresas</h3>
        <p>Administrar empresas registradas</p>
    </a>

    <a href="?page=logout" class="card-admin">
        <h3>🚪 Cerrar sesión</h3>
        <p>Salir del panel de administración</p>
    </a>

</section>

<?php $this->stop() ?>
