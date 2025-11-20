<?php $this->layout('layout', ['title' => 'Registro de Usuario']) ?>

<?php $this->start('extraHead') ?>
  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/ModalCamara.css">
  <script src="js/CapturarFoto.js"></script>
<?php $this->stop() ?>

<?php $this->start('contenido') ?>
  <div class="registro-container">
    <h1>Registro de Usuario</h1>

    <?php if (!empty($mensaje)): ?>
      <p class="mensaje-exito"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <form action="?page=registroUser" method="POST" enctype="multipart/form-data">
      <!-- Datos comunes -->
      <label for="gmail">Correo electrónico</label>
      <input type="email" id="gmail" name="gmail" required>
      <span class="error" id="error-gmail"></span>

      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required>
      <span class="error" id="error-password"></span>

      <label for="rol">Tipo de usuario</label>
      <select id="rol" name="rol" required>
        <option value="">Selecciona un rol</option>
        <option value="Alumno">Alumno</option>
        <option value="Empresa">Empresa</option>
      </select>
      <span class="error" id="error-rol"></span>

      <!-- Campos de Alumno -->
      <div id="campos-alumno" class="campo-extra">
        <h3>Datos del Alumno</h3>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre">
        <span class="error" id="error-nombre"></span>

        <label for="apellido1">Primer apellido</label>
        <input type="text" id="apellido1" name="apellido1">
        <span class="error" id="error-apellido1"></span>

        <label for="apellidos2">Segundo apellido</label>
        <input type="text" id="apellido2" name="apellido2">

        <label for="tlf">Teléfono</label>
        <input type="text" id="tlf" name="tlf">
        <span class="error" id="error-tlf"></span>

        <label for="f_nacimiento">Fecha de nacimiento</label>
        <input type="date" id="f_nacimiento" name="f_nacimiento">

        <label for="familia_nuevo">Familia Profesional</label>
        <select id="familia_nuevo" name="id_familia">
            <option value="">Selecciona una familia</option>
            <?php foreach ($familiasConCiclos as $f): ?>
                <option value="<?= $f['id_familia'] ?>">
                    <?= $f['familia'] ?>
                </option>
            <?php endforeach; ?>
        </select>

      <label for="ciclo_nuevo">Ciclo Formativo</label>
      <select id="ciclo_nuevo" name="id_ciclo" disabled>
          <option value="">Selecciona un ciclo</option>
          <?php foreach ($familiasConCiclos as $f): ?>
              <?php foreach ($f['ciclos'] as $c): ?>
                  <option value="<?= $c['id_ciclo'] ?>" data-familia="<?= $f['id_familia'] ?>">
                      <?= $c['nombre'] ?>
                  </option>
              <?php endforeach; ?>
          <?php endforeach; ?>
      </select>

        <!--El campo de foto debo de mostrar la camra para que te la heche la foto y entonces guardas en la base de datos esa foto con el nombre foto + el id de alumno  y tendras la caprtea imagnes en tu proyecto que se almacenara ahi la foto y luego la buscara en relacion a ese id  -->
        <button id="abrirCamara" type="button">📸 Tomar Foto</button>
        <input type="hidden" id="fotoBase64" name="fotoBase64">


        <!--Modal camara -->
        <div id="modalCamara" class="modal">
          <div class="modal-content">
            <span id="cerrar">&times;</span>
            <h3>Tomar Foto</h3>
            <video id="video" autoplay playsinline width="400" height="300"></video>
            <div id="recorte"></div>
            <canvas id="canvas" hidden></canvas>
            <br>
            <button id="capturar">Capturar</button>
          </div>
        </div>


        <!--El campo cv lo mimso lo guardas con el nombre curriculum + ese id y la carpeta curriculum que ha se almacenara par aluego buscarla -->
        <label for="cvFile">Subir CV (PDF):</label>
        <input type="file" id="cvFileNuevo" name="cvFileNuevo" accept="application/pdf">

      </div>

      <!-- Campos de Empresa -->
      <div id="campos-empresa" class="campo-extra" >
        <h3>Datos de la Empresa</h3>
        <label>Nombre Empresa</label>
        <input type="text" id="nombre_empresa" name="nombre_empresa">
        <span class="error" id="error-nombre_empresa"></span>

        <label for="Direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion">

        <label>Correo Oficial</label>
        <input type="email" id="correo_oficial" name="correo_oficial">
        <span class="error" id="error-correo_oficial"></span>

        <label for="Correo_Contacto">Correo Contacto</label>
        <input type="gmail" id="correo_contacto" name="correo_contacto">

        <label>Teléfono Contacto</label>
        <input type="text" id="tlf_contacto" name="tlf_contacto">
        <span class="error" id="error-tlf_contacto"></span>

      <!-- Campo logotipo que lo selccionas se guarda el logotipo .jpg + ese id empresa y luego la caprtea Iamgenes que hay lo cogera si no hay un logotipo habra uno por defecto en la carpeta de Imagenes llamdao DefaultLogotipo.jpg-->
        <label for="logotipo">Logotipo</label>
        <input type="file" id="logotipo" name="logotipo" accept="image/jpeg,image/png">>
      
      </div>

      <button type="submit">Registrar</button>
      <p>¿Ya tienes cuenta? <a href="?page=login">Inicia sesión aquí</a></p>
    </form>
  </div>
    <script src="js/RegistroUser.js"></script>
    <script src="js/Validaciones.js"></script>

<?php $this->stop() ?>
