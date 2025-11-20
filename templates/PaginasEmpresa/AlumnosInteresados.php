<?php $this->layout('PaginasEmpresa/LayoutEmpresa', ['title' => 'Alumnos interesados']) ?>

<?php $this->start('contenido') ?>

<div class="interesados-container">

    <h1 class="interesados-titulo">👨‍🎓 Alumnos interesados en la oferta</h1>

    <?php if (!empty($alumnos)): ?>
    <table class="tabla-interesados">

        <thead>
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>CV</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td>
                        <img src="Imagenes/<?= htmlspecialchars($alumno['foto_nombre'] ?? 'silueta.jpg') ?>"
                             class="foto-interesado">
                    </td>

                    <td><?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido1'] . ' ' . $alumno['apellido2']) ?></td>

                    <td><?= htmlspecialchars($alumno['email'] ?? 'No disponible') ?></td>

                    <td>
                        <?php if (!empty($alumno['cv'])): ?>
                            <a class="btn-cv"
                               href="api/verCV.php?id_alumno=<?= $alumno['id_alumno'] ?>&cv=<?= $alumno['cv'] ?>"
                               target="_blank">
                                📄 Ver CV
                            </a>
                        <?php else: ?>
                            <span class="cv-none">Sin CV</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <?php else: ?>

        <p class="interesados-vacio">No hay alumnos interesados todavía.</p>

    <?php endif; ?>

    <a href="?page=ofertasEmpresa" class="volver-ofertas">← Volver a mis ofertas</a>
</div>

<?php $this->stop() ?>
