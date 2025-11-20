<!DOCTYPE html>
<html lang="es">
<head>
  <?php $this->insert('head', ['title' => $title]) ?>
</head>

<body class="alumno">

<?php
use App\Helpers\Session;
Session::start();

$alumno = Session::get('usuario');

$foto = !empty($alumno['foto_nombre'])
    ? "Imagenes/" . $alumno['foto_nombre']
    : "Imagenes/silueta.jpg";
?>

<!-- NAV ALUMNO -->
<nav class="menu-alumno">

    <a href="?page=panelAlumno" class="item-menu">🏠 Inicio</a>

    <a href="?page=ofertasAlumno" class="item-menu">💼 Ofertas</a>

    <a href="?page=perfilAlumno" class="item-menu perfil-alumno">
        <img src="<?= $foto ?>" alt="Perfil" class="foto-perfil">
        Mi Perfil
    </a>

    <a href="?page=home" class="cerrar-sesion">Salir</a>
</nav>

<!-- CONTENIDO -->
<div class="contenido-alumno">
    <?= $this->section('contenido') ?>
</div>

<!-- FOOTER -->
<footer class="footer-alumno">
    <p>Portal de Empleo - Área del Alumno © 2025</p>
</footer>

</body>
</html>
