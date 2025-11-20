<?php $this->layout('PaginasAdmin/LayoutAdmin', ['title' => 'Editar Empresa']); ?>

<?php $this->start('contenido') ?>

<h1 class="titulo-admin">Editar Empresa</h1>

<form method="POST" action="?page=editarEmpresa" enctype="multipart/form-data" class="form-admin">

    <input type="hidden" name="id_empresa" value="<?= $empresa->getIdEmpresa() ?>">

    <label for="nombre_empresa_editar">Nombre Empresa:</label>
    <input type="text" id="nombre_empresa_editar" name="nombre_empresa" 
           value="<?= htmlspecialchars($empresa->getNombreEmpresa()) ?>" required>
    <span class="error" id="error-nombre_empresa_editar"></span>

    <label for="direccion_empresa_editar">Dirección:</label>
    <input type="text" id="direccion_empresa_editar" name="direccion" 
           value="<?= htmlspecialchars($empresa->getDireccion()) ?>">

    <label for="correo_oficial_editar">Correo Oficial:</label>
    <input type="email" id="correo_oficial_editar" name="correo_oficial" 
           value="<?= htmlspecialchars($empresa->getCorreoOficial()) ?>">
    <span class="error" id="error-correo_oficial_editar"></span>

    <label for="correo_contacto_editar">Correo Contacto:</label>
    <input type="email" id="correo_contacto_editar" name="correo_contacto" 
           value="<?= htmlspecialchars($empresa->getCorreoContacto()) ?>">

    <label for="tlf_contacto_editar">Teléfono:</label>
    <input type="text" id="tlf_contacto_editar" name="tlf_contacto" 
           value="<?= htmlspecialchars($empresa->getTlfContacto()) ?>">
    <span class="error" id="error-tlf_contacto_editar"></span>

    <label for="logotipo_editar">Logotipo:</label>
    <input type="file" id="logotipo_editar" name="logotipo" accept="image/jpeg,image/png">

    <button type="submit" class="btn-guardar-admin">Guardar Cambios</button>

</form>

<?php $this->stop() ?>
