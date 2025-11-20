<?php
use App\Helpers\Session;

Session::start();

$alumno = $alumno ?? Session::get('alumno');
?>

<?php $this->layout('PaginasAlumno/LayoutAlumno', ['title' => 'Mi Perfil']) ?>

<?php $this->start('contenido') ?>

<div class="perfil-alumno-container">

    <!-- TARJETA DEL PERFIL -->
    <div class="perfil-card">

        <img class="perfil-foto" 
             src="Imagenes/<?= $alumno['foto_nombre'] ?: 'silueta.jpg' ?>" 
             alt="Foto alumno">

        <h1 class="perfil-nombre">
            <?= htmlspecialchars($alumno['nombre'] . " " . $alumno['apellido1']) ?>
        </h1>

        <p class="perfil-info"><b>Email:</b> <?= htmlspecialchars($alumno['gmail']) ?></p>
        <p class="perfil-info"><b>Teléfono:</b> <?= htmlspecialchars($alumno['tlf']) ?></p>
        <p class="perfil-info"><b>Fecha nacimiento:</b> <?= htmlspecialchars($alumno['f_nacimiento']) ?></p>

        <button id="btnEditarPerfil" class="btn-editar-perfil">✏️ Editar Perfil</button>
    </div>


    <!-- MODAL DE EDICIÓN -->
    <div id="modalPerfil" class="modal-perfil hidden">
        <div class="modal-perfil-content">

            <h2>Editar Perfil</h2>

            <form id="formEditarAlumno" enctype="multipart/form-data">

                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= $alumno['nombre'] ?>">

                <label>1er Apellido:</label>
                <input type="text" name="apellido1" value="<?= $alumno['apellido1'] ?>">

                <label>2º Apellido:</label>
                <input type="text" name="apellido2" value="<?= $alumno['apellido2'] ?>">

                <label>Teléfono:</label>
                <input type="text" name="tlf" value="<?= $alumno['tlf'] ?>">

                <label>Fecha nacimiento:</label>
                <input type="date" name="f_nacimiento" value="<?= $alumno['f_nacimiento'] ?>">

                <div class="modal-botones">
                    <button type="submit" class="btn-guardar-modal">Guardar cambios</button>
                    <button type="button" id="cerrarModal" class="btn-cerrar-modal">Cancelar</button>
                </div>

            </form>
        </div>
    </div>

</div>

<script src="js/PerfilAlumno.js"></script>

<?php $this->end() ?>
