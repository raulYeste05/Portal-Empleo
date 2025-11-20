<?php $this->layout('PaginasEmpresa/LayoutEmpresa', ['title' => 'Panel Empresa']) ?>

<?php $this->start('contenido') ?>

<div class="panel-empresa-container">

    <h1 class="panel-empresa-titulo">
        Bienvenido, <?= htmlspecialchars($empresa['nombre_empresa'] ?? 'Empresa') ?> 👋
    </h1>

    <h2 class="panel-empresa-subtitulo">Selecciona una opción</h2>

    <div class="panel-empresa-opciones">

        <a href="?page=perfilEmpresa" class="opcion-card">
            <div class="icono-opcion">👤</div>
            <h3>Ver Perfil</h3>
            <p>Consulta o edita los datos de tu empresa.</p>
        </a>

        <a href="?page=ofertasEmpresa" class="opcion-card">
            <div class="icono-opcion">📄</div>
            <h3>Mis Ofertas</h3>
            <p>Gestiona las ofertas que has publicado.</p>
        </a>

    </div>

</div>

<?php $this->stop() ?>
