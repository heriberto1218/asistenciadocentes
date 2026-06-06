<?php

use App\Core\View;

$title = 'Editar Clase';

$dias = [
    1 => 'Lunes', 2 => 'Martes', 3 => 'Miercoles',
    4 => 'Jueves', 5 => 'Viernes', 6 => 'Sabado', 7 => 'Domingo',
];
$dia = '';
if (!empty($clase['fecha'])) {
    $ts = strtotime($clase['fecha']);
    $dia = $ts ? ($dias[(int) date('N', $ts)] ?? '') : '';
}
?>
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="section-title">Panel Docente / Mis Clases</span>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-pencil-square me-1"></i> Editar Clase
            </h1>
            <p class="text-secondary mb-0">Modifica los datos de la clase registrada.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="/docente/mis-clases" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Volver a Mis Clases
            </a>
        </div>
    </div>
</div>

<div class="card page-card">
    <div class="card-body p-4">
        <form method="POST" action="/docente/clases/<?= (int) $clase['id'] ?>">
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="docente_id" value="<?= (int) $clase['docente_id'] ?>">

            <div class="row g-3 mb-4 bg-light p-3 rounded-3 border">
                <div class="col-lg-6">
                    <label class="form-label fw-semibold" for="asignatura">Asignatura</label>
                    <input class="form-control <?= isset($errors['asignatura']) ? 'is-invalid' : '' ?>" id="asignatura" name="asignatura" value="<?= View::e($clase['asignatura'] ?? '') ?>" placeholder="Ej. Álgebra">
                    <?php if (isset($errors['asignatura'])): ?><div class="invalid-feedback"><?= View::e($errors['asignatura']) ?></div><?php endif; ?>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-semibold" for="aula">Aula</label>
                    <input class="form-control <?= isset($errors['aula']) ? 'is-invalid' : '' ?>" id="aula" name="aula" value="<?= View::e($clase['aula'] ?? '') ?>" placeholder="Ej. C9">
                    <?php if (isset($errors['aula'])): ?><div class="invalid-feedback"><?= View::e($errors['aula']) ?></div><?php endif; ?>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-semibold" for="numero_horas">Nro. de horas</label>
                    <input type="number" min="1" max="12" class="form-control text-center fw-bold <?= isset($errors['numero_horas']) ? 'is-invalid' : '' ?>" id="numero_horas" name="numero_horas" value="<?= View::e($clase['numero_horas'] ?? '') ?>">
                    <?php if (isset($errors['numero_horas'])): ?><div class="invalid-feedback"><?= View::e($errors['numero_horas']) ?></div><?php endif; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table report-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Día</th>
                            <th>Tema desarrollado</th>
                            <th>Fecha</th>
                            <th>Hora inicio</th>
                            <th>Firma inicio</th>
                            <th>Hora término</th>
                            <th>Firma término</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="min-width:120px">
                                <input class="form-control text-center fw-semibold bg-light" value="<?= View::e($dia) ?>" readonly>
                            </td>
                            <td style="min-width:220px">
                                <input class="form-control <?= isset($errors['tema']) ? 'is-invalid' : '' ?>" id="tema" name="tema" value="<?= View::e($clase['tema'] ?? '') ?>" placeholder="Tema dictado">
                                <?php if (isset($errors['tema'])): ?><div class="invalid-feedback d-block"><?= View::e($errors['tema']) ?></div><?php endif; ?>
                            </td>
                            <td style="min-width:155px">
                                <input type="date" class="form-control <?= isset($errors['fecha']) ? 'is-invalid' : '' ?>" id="fecha" name="fecha" value="<?= View::e($clase['fecha'] ?? '') ?>">
                                <?php if (isset($errors['fecha'])): ?><div class="invalid-feedback d-block"><?= View::e($errors['fecha']) ?></div><?php endif; ?>
                            </td>
                            <td style="min-width:150px">
                                <input type="time" class="form-control <?= isset($errors['hora_inicio']) ? 'is-invalid' : '' ?>" id="hora_inicio" name="hora_inicio" value="<?= View::e(substr((string) ($clase['hora_inicio'] ?? ''), 0, 5)) ?>">
                                <?php if (isset($errors['hora_inicio'])): ?><div class="invalid-feedback d-block"><?= View::e($errors['hora_inicio']) ?></div><?php endif; ?>
                            </td>
                            <td style="min-width:120px">
                                <input class="form-control" name="firma" value="<?= View::e($clase['firma'] ?? '') ?>" placeholder="Firma inicio">
                            </td>
                            <td style="min-width:150px">
                                <input type="time" class="form-control <?= isset($errors['hora_termino']) ? 'is-invalid' : '' ?>" id="hora_termino" name="hora_termino" value="<?= View::e(substr((string) ($clase['hora_termino'] ?? ''), 0, 5)) ?>">
                                <?php if (isset($errors['hora_termino'])): ?><div class="invalid-feedback d-block"><?= View::e($errors['hora_termino']) ?></div><?php endif; ?>
                            </td>
                            <td style="min-width:120px">
                                <input class="form-control" name="firma_termino" value="<?= View::e($clase['firma_termino'] ?? '') ?>" placeholder="Firma término">
                            </td>
                            <td style="min-width:230px">
                                <textarea class="form-control" id="observaciones" name="observaciones" rows="1" placeholder="Observaciones"><?= View::e($clase['observaciones'] ?? '') ?></textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex gap-2 justify-content-end">
                <a href="/docente/mis-clases" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-x-circle me-1"></i> Cancelar
                </a>
                <button class="btn btn-primary px-4" type="submit">
                    <i class="bi bi-save me-1"></i> Actualizar Clase
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fechaInput = document.getElementById('fecha');
    const horaInicio = document.getElementById('hora_inicio');
    const horaTermino = document.getElementById('hora_termino');
    const numeroHoras = document.getElementById('numero_horas');
    const dias = ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];

    function updateDayPreview() {
        if (!fechaInput.value) return;
        const date = new Date(fechaInput.value + 'T00:00:00');
        const diaCells = document.querySelectorAll('.table tbody td:first-child input');
        diaCells.forEach(function(el) { el.value = dias[date.getDay()] || ''; });
    }

    function minutesFromTime(value) {
        if (!value) return null;
        const [hours, minutes] = value.split(':').map(Number);
        return (hours * 60) + minutes;
    }

    function calculateHours() {
        const start = minutesFromTime(horaInicio.value);
        const end = minutesFromTime(horaTermino.value);
        if (start === null || end === null || end <= start) return;
        numeroHoras.value = Math.max(1, Math.ceil((end - start) / 50));
    }

    if (fechaInput) fechaInput.addEventListener('change', updateDayPreview);
    if (horaInicio) horaInicio.addEventListener('change', calculateHours);
    if (horaTermino) horaTermino.addEventListener('change', calculateHours);
});
</script>
