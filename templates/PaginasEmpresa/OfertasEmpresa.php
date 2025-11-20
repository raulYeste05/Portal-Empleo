<?php $this->layout('PaginasEmpresa/LayoutEmpresa', ['title' => 'Ofertas Publicadas']) ?>

<?php $this->start('contenido') ?>

<h1 class="titulo-ofertas-empresa">📋 Ofertas Publicadas</h1>

<a href="?page=nuevaOferta" class="btn-nueva-oferta">➕ Nueva Oferta</a>

<div class="tabla-contenedor-empresa">
    <table class="tabla-empresa">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Ciclos Formativos</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($ofertas)): ?>
                <?php foreach ($ofertas as $oferta): ?>

                    <?php
                        $repo = new \App\Repositories\OfertaRepo();
                        $ciclos = $repo->findCiclosByOferta($oferta->getIdOferta());
                        $textoCiclos = !empty($ciclos)
                            ? implode(", ", array_column($ciclos, 'nombre'))
                            : "<span class='sin-ciclos'>Sin ciclos asignados</span>";
                    ?>

                    <tr>
                        <td><?= htmlspecialchars($oferta->getIdOferta()) ?></td>
                        <td><?= htmlspecialchars($oferta->getDescripcion()) ?></td>
                        <td><?= htmlspecialchars($oferta->getFechaInicio()) ?></td>
                        <td><?= htmlspecialchars($oferta->getFechaFin()) ?></td>
                        <td><?= $textoCiclos ?></td>

                        <td>
                            <?php if ($oferta->getActiva()): ?>
                                <span class="estado-activa">✔ Activa</span>
                            <?php else: ?>
                                <span class="estado-inactiva">✘ Inactiva</span>
                            <?php endif; ?>
                        </td>

                        <td class="acciones-oferta">
                            <a href="?page=editarOferta&id=<?= $oferta->getIdOferta() ?>" class="btn-accion editar">✏️ Editar</a>

                            <a href="?page=eliminarOferta&id=<?= $oferta->getIdOferta() ?>"
                               class="btn-accion eliminar"
                               onclick="return confirm('¿Seguro que deseas eliminar esta oferta?');">
                               🗑️ Eliminar
                            </a>

                            <a href="?page=verInteresados&id=<?= $oferta->getIdOferta() ?>" class="btn-accion ver">
                                👀 Ver interesados
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="sin-ofertas">No hay ofertas registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $this->stop() ?>
