<?php

use App\Core\View;

$dias = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];

?>
<form class="panel" method="post" action="<?= View::e($action) ?>">
    <?php if ($method !== 'POST'): ?>
        <input type="hidden" name="_method" value="<?= View::e($method) ?>">
    <?php endif; ?>

    <div class="form-grid">
        <label class="span-2">
            Docente
            <input name="docente" value="<?= View::e($asistencia['docente'] ?? '') ?>" placeholder="Nombre del docente">
            <?php if (isset($errors['docente'])): ?><span class="error"><?= View::e($errors['docente']) ?></span><?php endif; ?>
        </label>

        <label class="span-2">
            Asignatura
            <input name="asignatura" value="<?= View::e($asistencia['asignatura'] ?? '') ?>" placeholder="Nombre de la asignatura">
            <?php if (isset($errors['asignatura'])): ?><span class="error"><?= View::e($errors['asignatura']) ?></span><?php endif; ?>
        </label>

        <label>
            Dia
            <select name="dia">
                <option value="">Seleccionar</option>
                <?php foreach ($dias as $dia): ?>
                    <option value="<?= View::e($dia) ?>" <?= (($asistencia['dia'] ?? '') === $dia) ? 'selected' : '' ?>><?= View::e($dia) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['dia'])): ?><span class="error"><?= View::e($errors['dia']) ?></span><?php endif; ?>
        </label>

        <label>
            Fecha
            <input type="date" name="fecha" value="<?= View::e($asistencia['fecha'] ?? '') ?>">
            <?php if (isset($errors['fecha'])): ?><span class="error"><?= View::e($errors['fecha']) ?></span><?php endif; ?>
        </label>

        <label>
            Hora de inicio
            <input type="time" name="hora_inicio" value="<?= View::e($asistencia['hora_inicio'] ?? '') ?>">
            <?php if (isset($errors['hora_inicio'])): ?><span class="error"><?= View::e($errors['hora_inicio']) ?></span><?php endif; ?>
        </label>

        <label>
            Hora de termino
            <input type="time" name="hora_fin" value="<?= View::e($asistencia['hora_fin'] ?? '') ?>">
            <?php if (isset($errors['hora_fin'])): ?><span class="error"><?= View::e($errors['hora_fin']) ?></span><?php endif; ?>
        </label>

        <label class="span-2">
            Tema desarrollado
            <input name="tema" value="<?= View::e($asistencia['tema'] ?? '') ?>" placeholder="Tema trabajado en clase">
            <?php if (isset($errors['tema'])): ?><span class="error"><?= View::e($errors['tema']) ?></span><?php endif; ?>
        </label>

        <label>
            Aula
            <input name="aula" value="<?= View::e($asistencia['aula'] ?? '') ?>" placeholder="Ej. C9">
            <?php if (isset($errors['aula'])): ?><span class="error"><?= View::e($errors['aula']) ?></span><?php endif; ?>
        </label>

        <label>
            Nro. de horas
            <input type="number" min="1" max="12" name="numero_horas" value="<?= View::e((string) ($asistencia['numero_horas'] ?? '')) ?>">
            <?php if (isset($errors['numero_horas'])): ?><span class="error"><?= View::e($errors['numero_horas']) ?></span><?php endif; ?>
        </label>

        <label>
            Firma inicio
            <input name="firma_inicio" value="<?= View::e($asistencia['firma_inicio'] ?? '') ?>" placeholder="Nombre o marca">
        </label>

        <label>
            Firma termino
            <input name="firma_fin" value="<?= View::e($asistencia['firma_fin'] ?? '') ?>" placeholder="Nombre o marca">
        </label>

        <label class="span-4">
            Observaciones
            <textarea name="observaciones" placeholder="Observaciones adicionales"><?= View::e($asistencia['observaciones'] ?? '') ?></textarea>
        </label>
    </div>

    <div class="actions" style="margin-top: 18px;">
        <button type="submit">Guardar</button>
        <a class="button secondary" href="/asistencias">Cancelar</a>
    </div>
</form>
