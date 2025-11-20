<?php
use App\Repositories\FamiliaCicloRepo;

$repoFC = new FamiliaCicloRepo();
$familiasConCiclos = $repoFC->findAllWithCiclos();
?>

<?php $this->layout('PaginasAdmin/LayoutAdmin', ['title' => 'Panel Admin']) ?>

<?php $this->start('contenido') ?>

<h1 class="titulo-admin">Listado de Alumnos</h1>

<div class="tabla-contenedor">

  <!-- Fila 1: botones principales -->
  <div class="fila-superior">
    <div class="centro">
      <button id="btnCargar" class="btn-cargar">🔄 Cargar Alumnos</button>
    </div>
    <div class="derecha">
      <button id="btnNuevo" class="btn-nuevo">➕ Nuevo Alumno</button>
    </div>
  </div>

  <!-- Fila 2: filtros -->
  <div class="fila-filtros">
    <!-- izquierda -->
    <div class="izquierda grupo-orden">
      <label for="ordenarPor">Ordenar por:</label>
      <select id="ordenarPor">
        <option value="">-- Selecciona --</option>
        <option value="nombre_asc">Nombre (A → Z)</option>
        <option value="nombre_desc">Nombre (Z → A)</option>
        <option value="fecha_reciente">Fecha Nacimiento (más reciente)</option>
        <option value="fecha_antigua">Fecha Nacimiento (más antigua)</option>
      </select>
    </div>

    <!-- centro -->
    <div class="centro grupo-busqueda">
      <input type="text" id="buscador" placeholder="Buscar por nombre, email o teléfono...">
      <button id="btnBuscar" class="btn-cargar">🔍 Buscar</button>
    </div>

    <!-- derecha -->
    <div class="derecha grupo-CargaMasiva">
      <label for="btnCargarMasiva">Carga masiva</label>
      <input type="file" id="btnCargarMasiva" accept=".csv">
      <a href="Documentos/ejemplo_alumnos.csv" download class="btn-descargar-ejemplo">
        📄 Descargar ejemplo
      </a>
    </div>

  </div>
  <table id="tablaAlumnos">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido1</th>
        <th>Apellido2</th>
        <th>Teléfono</th>
        <th>Fecha Nacimiento</th>
        <th>Ciclos Formativos</th>
        <th>Email</th>
        <th>Cv</th>
        <th>Foto</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <!-- Los datos se insertan dinámicamente aquí -->
    </tbody>
  </table>
</div>


<!-- MODAL NUEVO ALUMNO (ADMIN) -->
<div id="modalNuevoAlumno" class="modal">
  <div class="modal-contenido">
    <span class="cerrar">&times;</span>
    <h2>➕ Nuevo Alumno</h2>

    <form id="formNuevoAlumno">
      <label>Gmail (usuario):</label>
      <input type="email" id="gmail_user" required placeholder="ejemplo@gmail.com">
      <span class="error" id="error-gmail_user"></span>

      <label>Contraseña:</label>
      <input type="password" id="password_user" placeholder="Por defecto 1234">

      <label>Nombre:</label>
      <input type="text" id="nombre_nuevo" required>
      <span class="error" id="error-nombre_nuevo"></span>

      <label>Apellido 1:</label>
      <input type="text" id="apellido1_nuevo">
      <span class="error" id="error-apellido1_nuevo"></span>

      <label>Apellido 2:</label>
      <input type="text" id="apellido2_nuevo">

      <label>Teléfono:</label>
      <input type="text" id="tlf_nuevo">
      <span class="error" id="error-tlf_nuevo"></span>

      <label>Fecha nacimiento:</label>
      <input type="date" id="f_nacimiento_nuevo">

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



      <label>Email:</label>
      <input type="email" id="email_nuevo">

      <label for="cvFile">Subir CV (PDF):</label>
      <input type="file" id="cvFileNuevo" name="cv_pdf" accept="application/pdf">

      <img id="previewFotoNuevo" src="/Imagenes/silueta.jpg" alt="Foto alumno">
      <button id="abrirCamaraNuevo" type="button">📸 Tomar Foto</button>
      <input type="hidden" id="fotoBase64Nuevo" name="fotoBase64">

      <button type="submit" id="btnGuardarNuevo" class="btn-nuevo">Guardar Alumno</button>
    </form>
  </div>
</div>

<!-- Modal de cámara (para nuevo alumno) -->
<div id="modalCamaraNuevo" class="modal">
  <div class="modal-content">
    <span id="cerrarNuevoCamara" class="cerrar">&times;</span>
    <h3>Tomar Foto</h3>
    <video id="videoNuevo" autoplay playsinline width="400" height="300"></video>
    <canvas id="canvasNuevo" hidden></canvas>
    <br>
    <button id="capturarNuevo">Capturar</button>
  </div>
</div>



<!--  MODAL EDITAR -->
<div id="modalEditar" class="modal">
  <div class="modal-contenido">
    <span class="cerrar">&times;</span>
    <h2 id="modalTitulo">Editar Alumno</h2>
    <form id="formAlumno">
      <input type="hidden" id="id_alumno">
      <label>Nombre:</label>
      <input type="text" id="nombre" required>
      <span class="error" id="error-nombre"></span>

      <label>Apellido 1:</label>
      <input type="text" id="apellido1">
      <span class="error" id="error-apellido1"></span>
      
      <label>Apellido 2:</label>
      <input type="text" id="apellido2">

      <label>Teléfono:</label>
      <input type="text" id="tlf">
      <span class="error" id="error-tlf"></span>

      <label>Fecha nacimiento:</label>
      <input type="date" id="f_nacimiento">

      <label for="ciclos_editar">Ciclo Formativo</label>
      <input type="text" id="ciclos_editar" class="input-text" readonly>


      <label>Email:</label>
      <input type="email" id="email">

      <label>CV actual:</label>
      <div id="cvActual">
        <a id="linkCv" href="#" target="_blank" class="link-archivo"></a>
      </div>

      <label>Subir nuevo CV:</label>
      <input type="file" id="cvFile" name="cv_pdf" accept="application/pdf">

      <img id="previewFoto" src="/Imagenes/silueta.jpg" alt="Foto alumno">
      <button id="abrirCamara" type="button">📸 Cambiar Foto</button>
      <input type="hidden" id="fotoBase64" name="fotoBase64">

      
      <button type="submit" id="btnGuardar" class="btn-nuevo">Guardar</button>
    </form>
  </div>
</div>

<!--  MODAL CONFIRMACIÓN ELIMINAR -->
<div id="modalEliminar" class="modal">
  <div class="modal-contenido modal-large"">
    <span class="cerrar">&times;</span>
    <h2>¿Seguro que deseas eliminar este alumno?</h2>
    <p id="textoEliminar"></p>
    <div class="modal-contenido modal-large">
      <button id="btnConfirmarEliminar" class="btn-eliminar">Sí, eliminar</button>
      <button id="btnCancelarEliminar" class="btn-editar">Cancelar</button>
    </div>
  </div>
</div>

<!-- MODAL DE CÁMARA -->
<div id="modalCamara" class="modal">
  <div class="modal-contenido">
    <span id="cerrar">&times;</span>
    <h3>Tomar Foto</h3>
    <video id="video" autoplay playsinline width="400" height="300"></video>
    <canvas id="canvas" hidden></canvas>
    <br>
    <button id="capturar">Capturar</button>
  </div>
</div>

<!--  MODAL DE CARGA MASIVA -->
<div id="modalMasiva" class="modal">
  <div class="modal-contenido" class="modal-contenido modal-large">
    <span class="cerrar">&times;</span>
    <h2>Vista previa de alumnos detectados</h2>

    <table id="tablaPreview" class="tabla">
      <thead></thead>
      <tbody></tbody>
    </table>

    <div class="modal-contenido modal-large">
      <button id="btnConfirmarMasiva" class="btn-nuevo">✅ Confirmar carga</button>
      <button id="btnCancelarMasiva" class="btn-eliminar">❌ Cancelar</button>
    </div>
  </div>
</div>


<script src="js/CapturarFoto.js"></script>
<script src="js/alumnos.js"></script>
<script src="js/Validaciones.js"></script>

<?php $this->stop() ?>
