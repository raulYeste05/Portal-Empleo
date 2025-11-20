<?php $this->layout('PaginasEmpresa/LayoutEmpresa', ['title' => 'Nueva Oferta']) ?>

<?php $this->start('contenido') ?>

<div class="nueva-oferta-container">

    <h1 class="nueva-oferta-titulo">📝 Crear Nueva Oferta</h1>

    <form method="POST" action="?page=nuevaOferta" class="form-nueva-oferta">

        <label>Descripción:</label>
        <textarea name="descripcion" required rows="4"></textarea>

        <label>Fecha inicio:</label>
        <input type="date" name="fecha_inicio" required>

        <label>Fecha fin:</label>
        <input type="date" name="fecha_fin" required>

        <label>Ciclos formativos relacionados:</label>
        <select name="ciclos[]" multiple class="select-ciclos">
            <?php foreach ($ciclos as $ciclo): ?>
                <option value="<?= $ciclo->getIdCiclo() ?>">
                    <?= htmlspecialchars($ciclo->getNombre()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p class="nota-ciclos">(Mantén Ctrl o Cmd para seleccionar varios ciclos)</p>

        <button type="submit" class="btn-guardar-oferta">💾 Guardar Oferta</button>

    </form>

</div>

<?php $this->stop() ?>
