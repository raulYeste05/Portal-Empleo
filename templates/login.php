<?php $this->layout('layout', ['title' => 'Login']); ?>

<?php $this->start('extraHead') ?>
  <link rel="stylesheet" href="css/main.css">
<?php $this->stop() ?>

<?php $this->start('contenido') ?>

  <div class="login-container">

  <h1>Login</h1>
  
  <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <p class="error-login">Correo o contraseña incorrectos</p>
  <?php endif; ?>

  <form action="?page=loginAction" method="POST">

    <label for="gmail">Correo:</label>
    <input type="email" id="gmail" name="gmail" placeholder="ejemplo@gmail.com" required>

    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>

    <p>¿No tienes cuenta?<br>
      <a href="?page=registroUser">Regístrate aquí</a>
    </p>

  </form>

</div>


<?php $this->stop() ?>
