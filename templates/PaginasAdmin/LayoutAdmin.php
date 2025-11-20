<!DOCTYPE html>
<html lang="es">
<head>
  <?php $this->insert('head', ['title' => $title]) ?>
  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/modalCamara.css">
</head>

<body class="admin">

  <header class="header-admin">
  <div class="header-admin-top">
    <h1 class="header-title">Panel de Administración</h1>
    <img src="Imagenes/logo.png" class="logo-admin-img" alt="Logo">
  </div>

  <nav class="menu-admin-global">
    <a href="?page=listaAlumnos">👥 Ver Alumnos</a>
    <a href="?page=listaEmpresas">🏢 Ver Empresas</a>
    <a href="?page=logout" class="logout">🚪 Cerrar sesión</a>
  </nav>
</header>


  <main class="main-admin">
    <?= $this->section('contenido') ?>
  </main>

  <footer class="footer-admin">
    <div class="footer-content">
      <img src="/Imagenes/logo.png" alt="Logo" class="logo-footer-admin">
      <p>Panel de Administración © 2025</p>
    </div>
  </footer>

  <!-- Scripts globales -->
  <script src="js/Token.js"></script>
  <script src="js/Validaciones.js"></script>
</body>
</html>
