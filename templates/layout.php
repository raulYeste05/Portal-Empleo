<!DOCTYPE html>
<html lang="es">
<head>
  <?php $this->insert('head', ['title' => 'Inicio']); ?>
  <link rel="stylesheet" href="css/main.css">
  <?= $this->section('extraHead') ?>
</head>
<body class="home" >

  <header class="home-header">
  <nav id="menu" class="nav">

    <!-- Logo -->
    <div class="logo">
      <img src="Imagenes/logo.png" alt="Logo">
    </div>

    <!-- Botón abrir menú (solo móvil) -->
    <a href="#menu" class="menu-toggle">☰ Menú</a>

    <!-- Contenido del menú -->
    <div class="menu-contenido">
      <ul class="nav-enlaces">
        <li><a href="?page=home">Home</a></li>
        <li><a href="?page=solicitudes">Solicitudes</a></li>
        <li><a href="?page=ofertas">Ofertas</a></li>
        <li><a href="?page=notificaciones">Notificaciones</a></li>
      </ul>

      <!-- Botón cerrar menú -->
      <a href="#" class="close">Cerrar ×</a>
    </div>

    <!-- Botón login (oculto en móvil) -->
    <a href="?page=login" class="btn-login">Login</a>
  </nav>
</header>


  <main>
    <?= $this->section('contenido') ?>
  </main>

  <footer>
    <div class="footer">
      <div class="logo">
        <img src="Imagenes/logo.png" alt="Logo ProfExion">
      </div>
      <ul class="enlaces">
        <li><a href="#">Mapa del Sitio</a></li>
        <li><a href="#">Política de Privacidad</a></li>
        <li><a href="#">Política de Cookies</a></li>
      </ul>
    </div>
    <p class="copyright">Sitio web realizado por © 2025</p>
  </footer>

</body>
</html>
