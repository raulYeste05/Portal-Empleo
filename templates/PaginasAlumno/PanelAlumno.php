<?php
use App\Helpers\Session;

Session::start();

$usuario = Session::get('usuario');

if (!$usuario || $usuario['id_rol'] != 2) {
    header("Location: ?page=login");
    exit;
}
?>

<?php $this->layout('PaginasAlumno/LayoutAlumno', ['title' => 'Panel Alumno']) ?>

<?php $this->start('contenido') ?>

<div class="panel-alumno-bienvenida">
    <h1 class="titulo-bienvenida">
        Bienvenido, <?= htmlspecialchars($usuario['gmail']) ?> 👋
    </h1>

    <p class="texto-bienvenida">
        Has iniciado sesión como alumno.  
        Desde aquí puedes acceder a tus ofertas, solicitudes y actualizar tu perfil.
    </p>

    <div class="opciones-panel-alumno">
        <a href="?page=ofertasAlumno" class="btn-panel-alumno">💼 Ver Ofertas</a>
        <a href="?page=perfilAlumno" class="btn-panel-alumno">👤 Mi Perfil</a>
    </div>
</div>

<?php $this->end() ?>
