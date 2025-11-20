<?php $this->layout('PaginasAlumno/LayoutAlumno', ['title' => 'Ofertas recomendadas']) ?>

<?php $this->start('contenido') ?>

<h1 class="titulo-ofertas">Ofertas Recomendadas</h1>

<!-- BOTONES SUPERIORES -->
<div class="btns-ofertas-top">
    <button id="btnRecomendadas" class="btn-oferta activo">Recomendadas</button>
    <button id="btnInscrito" class="btn-oferta">Mis solicitudes</button>
</div>

<!-- FILTROS -->
<div class="filtros-ofertas">

    <div class="filtro-item">
        <label>Empresa:</label>
        <input type="text" id="fEmpresa" placeholder="Nombre o ID">
    </div>

    <div class="filtro-item">
        <label>Ciclo:</label>
        <select id="fCiclo">
            <option value="">Todos</option>
        </select>
    </div>

    <div class="filtro-item">
        <label>Desde:</label>
        <input type="date" id="fDesde">
    </div>

    <div class="filtro-item">
        <label>Hasta:</label>
        <input type="date" id="fHasta">
    </div>

    <button id="btnFiltrar" class="btn-filtrar">Filtrar</button>
</div>


<!-- TABLA DE OFERTAS -->
<div class="tabla-contenedor-ofertas">
    <table id="tablaOfertas" class="tabla-ofertas">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Empresa</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Ciclo</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script src="/js/ofertasAlumno.js"></script>

<?php $this->end() ?>
