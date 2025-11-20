<?php $this->layout('PaginasEmpresa/LayoutEmpresa', ['title' => 'Editar Oferta']) ?>

<?php $this->start('contenido') ?>

<div class="editar-oferta-container">

    <h1 class="editar-oferta-titulo">✏️ Editar Oferta</h1>

    <form method="POST" action="?page=editarOferta&id=<?= $oferta->getIdOferta() ?>" class="form-editar-oferta">

        <input type="hidden" name="id_oferta" value="<?= $oferta->getIdOferta() ?>">

        <label>Descripción:</label>
        <textarea name="descripcion" required rows="4"><?= htmlspecialchars($oferta->getDescripcion()) ?></textarea>

        <label>Fecha inicio:</label>
        <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($oferta->getFechaInicio()) ?>" required>

        <label>Fecha fin:</label>
        <input type="date" name="fecha_fin" value="<?= htmlspecialchars($oferta->getFechaFin()) ?>" required>

        <label>Selecciona los ciclos formativos:</label>
        <select name="ciclos[]" multiple class="select-ciclos">
            <?php foreach ($ciclos as $ciclo): ?>
                <?php $selected = in_array($ciclo->getIdCiclo(), $ciclosSeleccionados) ? 'selected' : ''; ?>
                <option value="<?= $ciclo->getIdCiclo() ?>" <?= $selected ?>>
                    <?= htmlspecialchars($ciclo->getNombre()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p class="nota-ciclos">(Mantén pulsada Ctrl o Cmd para seleccionar varios ciclos)</p>

        <button type="submit" class="btn-guardar-oferta">💾 Guardar Cambios</button>

    </form>

</div>

<?php $this->stop() ?>
