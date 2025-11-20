<?php $this->layout('PaginasAdmin/LayoutAdmin', ['title' => 'Panel Admin']) ?>
<?php $this->start('contenido') ?>

<h1 class="titulo-admin">Listado de Empresas</h1>

<!-- BOTÓN NUEVA EMPRESA -->
<a href="?page=nuevaEmpresa" class="btn-nuevo">➕ Añadir Empresa</a>

<!-- FORMULARIO FILTROS -->
<form method="GET" action="" class="filtros-empresa">
    <input type="hidden" name="page" value="listaEmpresas">

    <div class="grupo-filtro">
        <label for="busqueda">Buscar empresa:</label>
        <input 
            type="text" id="busqueda" name="busqueda"
            value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>"
            placeholder="Nombre, dirección o correo..."
        >
        <button type="submit" class="btn-buscar">🔍 Buscar</button>
        <a href="?page=listaEmpresas" class="btn-reset">Restablecer</a>
    </div>

    <div class="grupo-filtro">
        <label for="orden">Ordenar por:</label>
        <select name="orden" id="orden" onchange="this.form.submit()">
            <option value="">-- Seleccionar --</option>
            <option value="nombre" <?= (($_GET['orden'] ?? '') === 'nombre') ? 'selected' : '' ?>>Nombre (A-Z)</option>
            <option value="direccion" <?= (($_GET['orden'] ?? '') === 'direccion') ? 'selected' : '' ?>>Dirección (A-Z)</option>
            <option value="correo_oficial" <?= (($_GET['orden'] ?? '') === 'correo_oficial') ? 'selected' : '' ?>>Correo oficial (A-Z)</option>
        </select>
    </div>
</form>


<!-- TABLA DE EMPRESAS -->
<div class="tabla-contenedor">
<table class="tabla-admin">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre Empresa</th>
            <th>Dirección</th>
            <th>Correo Oficial</th>
            <th>Correo Contacto</th>
            <th>Teléfono</th>
            <th>Logotipo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($empresas)): ?>
            <?php foreach ($empresas as $empresa): ?>
                <tr>
                    <td><?= htmlspecialchars($empresa->getIdEmpresa()) ?></td>
                    <td><?= htmlspecialchars($empresa->getNombreEmpresa()) ?></td>
                    <td><?= htmlspecialchars($empresa->getDireccion() ?? '') ?></td>
                    <td><?= htmlspecialchars($empresa->getCorreoOficial() ?? '') ?></td>
                    <td><?= htmlspecialchars($empresa->getCorreoContacto() ?? '') ?></td>
                    <td><?= htmlspecialchars($empresa->getTlfContacto() ?? '') ?></td>

                    <td>
                        <?php 
                            $logotipo = $empresa->getLogotipo() ?: 'DefaultLogotipo.jpg';
                            $ruta = "Imagenes/" . htmlspecialchars($logotipo);
                        ?>
                        <img src="<?= $ruta ?>" alt="Logo" class="logo-tabla">
                    </td>

                    <td class="acciones-tabla">
                        <a href="?page=editarEmpresa&id=<?= $empresa->getIdEmpresa() ?>" class="btn-editar">✏️ Editar</a>
                        <a href="?page=eliminarEmpresa&id=<?= $empresa->getIdEmpresa() ?>" class="btn-eliminar"
                           onclick="return confirm('¿Seguro que deseas eliminar esta empresa?');">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8">No hay empresas registradas.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>


<!-- PAGINACIÓN -->
<?php if ($totalPaginas > 1): ?>
<div class="paginacion">
    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <?php if ($i == $pagina): ?>
            <span class="pag-actual"><?= $i ?></span>
        <?php else: ?>
            <a href="?page=listaEmpresas&p=<?= $i ?>" class="pag-link"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php $this->stop() ?>
