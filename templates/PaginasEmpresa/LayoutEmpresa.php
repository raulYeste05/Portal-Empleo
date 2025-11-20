<!DOCTYPE html>
<html lang="es">
<head>
    <?php $this->insert('head', ['title' => $title]) ?>

    <!-- Estilo general + estilo propio de empresas -->
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/Empresa.css">
</head>

<body class="body-empresa">

<?php
use App\Helpers\Session;
Session::start();

$empresa = Session::get('usuario');

$foto = !empty($empresa['logotipo'])
    ? "Imagenes/" . $empresa['logotipo']
    : "Imagenes/DefaultLogotipo.jpg";
?>

<!-- NAV SUPERIOR -->
<nav class="menu-empresa">
    <a href="?page=panelEmpresa" class="item-menu">🏠 Inicio</a>

    <a href="?page=perfilEmpresa" class="item-menu">
        <img src="<?= $foto ?>" alt="Logo" class="img-logo">
        Perfil
    </a>

    <a href="?page=ofertasEmpresa" class="item-menu">📄 Mis Ofertas</a>

    <a href="?page=logout" class="cerrar-sesion">🚪 Cerrar sesión</a>
</nav>

<!-- CONTENIDO -->
<main class="contenido-empresa">
    <?= $this->section('contenido') ?>
</main>

<!-- FOOTER -->
<footer class="footer-empresa">
    © Portal Empleo · Área de Empresas · 2025
</footer>

</body>
</html>
