<?php $this->layout('PaginasAdmin/LayoutAdmin', ['title' => 'Nueva Empresa']); ?>

<?php $this->start('contenido') ?>

<h1 class="titulo-admin">Nueva Empresa</h1>

<form method="POST" action="?page=nuevaEmpresa" enctype="multipart/form-data" class="form-admin">

    <label for="gmail_empresa">Correo de acceso (user):</label>
    <input type="email" id="gmail_empresa" name="gmail" required>
    <span class="error" id="error-gmail_empresa"></span>

    <label for="password_empresa">Contraseña de acceso:</label>
    <input type="password" id="password_empresa" name="password" required>
    <span class="error" id="error-password_empresa"></span>

    <label for="nombre_empresa_nueva">Nombre Empresa:</label>
    <input type="text" id="nombre_empresa_nueva" name="nombre_empresa" required>
    <span class="error" id="error-nombre_empresa_nueva"></span>

    <label for="direccion_empresa">Dirección:</label>
    <input type="text" id="direccion_empresa" name="direccion">

    <label for="correo_oficial_nueva">Correo Oficial:</label>
    <input type="email" id="correo_oficial_nueva" name="correo_oficial">
    <span class="error" id="error-correo_oficial_nueva"></span>

    <label for="correo_contacto_nueva">Correo Contacto:</label>
    <input type="email" id="correo_contacto_nueva" name="correo_contacto">

    <label for="tlf_contacto_nueva">Teléfono:</label>
    <input type="text" id="tlf_contacto_nueva" name="tlf_contacto">
    <span class="error" id="error-tlf_contacto_nueva"></span>

    <label for="logotipo_nueva">Logotipo:</label>
    <input type="file" id="logotipo_nueva" name="logotipo" accept="image/jpeg,image/png">

    <button type="submit" class="btn-guardar-admin">Guardar Empresa</button>

</form>

<div class="volver-admin">
    <a href="?page=listaEmpresas" class="btn-volver-admin">⬅ Volver a la lista</a>
</div>

<?php $this->stop() ?>
