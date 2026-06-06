<?php

use App\Core\View;

?>
<div class="row justify-content-center">
    <div class="col-12 col-xl-11">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="section-title">Modulo de clases</span>
                <h1 class="h3 fw-bold mb-1">Registrar horas dictadas</h1>
                <p class="text-secondary mb-0">Completa el horario, aula, numero de horas y observaciones de la clase.</p>
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2 align-items-md-end">
                <div class="d-flex gap-2">
                    <?php if (!\App\Http\Middleware\AuthMiddleware::isAuthenticated()): ?>
                    <a class="btn btn-outline-secondary" href="/docentes/crear">
                        <i class="bi bi-person-plus me-1"></i> Nuevo docente
                    </a>
                    <?php endif; ?>
                    <a class="btn btn-outline-secondary" href="/clases">
                        <i class="bi bi-table me-1"></i> Ver registros
                    </a>
                </div>
            </div>
        </div>

        <?php if ($workingHoursBlocked): ?>
            <div class="border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-3 p-3 shadow-sm mb-3">
                <i class="bi bi-clock-history me-1"></i>
                <strong>Fuera del horario laborable.</strong> Solo se pueden registrar clases de <strong>13:00 a 23:59</strong>.
            </div>
        <?php endif; ?>

        <?php if (!$docentes): ?>
            <div class="border border-warning-subtle bg-warning-subtle text-warning-emphasis rounded-3 p-3 shadow-sm">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Primero registra un docente para poder guardar horas dictadas.
            </div>
        <?php endif; ?>

        <?php if (isset($errors['duplicate'])): ?>
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    Swal.fire({
                        icon: 'warning',
                        title: '¡Conflicto de Registro!',
                        html: <?= json_encode($errors['duplicate']) ?>,
                        confirmButtonColor: 'var(--cpu-navy)',
                        customClass: {
                            popup: 'rounded-4 border-0 shadow-lg',
                            confirmButton: 'btn btn-primary px-4'
                        }
                    });
                });
            </script>
        <?php endif; ?>

        <form class="card page-card" method="post" action="/clases">
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <label class="form-label fw-semibold" for="docente_id">Docente</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                            <select class="form-select <?= isset($errors['docente_id']) ? 'is-invalid' : '' ?>" id="docente_id" name="docente_id">
                                <option value="">Seleccionar docente</option>
                                <?php foreach ($docentes as $docente): ?>
                                    <option value="<?= View::e((string) $docente['id']) ?>" <?= (string) ($clase['docente_id'] ?? '') === (string) $docente['id'] ? 'selected' : '' ?>>
                                        <?= View::e($docente['apellidos'] . ', ' . $docente['nombres']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['docente_id'])): ?><div class="invalid-feedback"><?= View::e($errors['docente_id']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <label class="form-label fw-semibold" for="asignatura">Asignatura</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-journal-bookmark"></i></span>
                            <input class="form-control <?= isset($errors['asignatura']) ? 'is-invalid' : '' ?>" id="asignatura" name="asignatura" value="<?= View::e($clase['asignatura'] ?? '') ?>" placeholder="Ej. Ecologia y medio ambiente">
                            <?php if (isset($errors['asignatura'])): ?><div class="invalid-feedback"><?= View::e($errors['asignatura']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="tema">Tema desarrollado</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input class="form-control <?= isset($errors['tema']) ? 'is-invalid' : '' ?>" id="tema" name="tema" value="<?= View::e($clase['tema'] ?? '') ?>" placeholder="Tema dictado en clase">
                            <?php if (isset($errors['tema'])): ?><div class="invalid-feedback"><?= View::e($errors['tema']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="fecha">Fecha</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" class="form-control <?= isset($errors['fecha']) ? 'is-invalid' : '' ?>" id="fecha" name="fecha" value="<?= View::e($clase['fecha'] ?? '') ?>">
                            <?php if (isset($errors['fecha'])): ?><div class="invalid-feedback"><?= View::e($errors['fecha']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="hora_inicio">Hora de inicio</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock"></i></span>
                            <input type="time" class="form-control <?= isset($errors['hora_inicio']) ? 'is-invalid' : '' ?>" id="hora_inicio" name="hora_inicio" value="<?= View::e($clase['hora_inicio'] ?? '') ?>">
                            <?php if (isset($errors['hora_inicio'])): ?><div class="invalid-feedback"><?= View::e($errors['hora_inicio']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="hora_termino">Hora de termino</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock-history"></i></span>
                            <input type="time" class="form-control <?= isset($errors['hora_termino']) ? 'is-invalid' : '' ?>" id="hora_termino" name="hora_termino" value="<?= View::e($clase['hora_termino'] ?? '') ?>">
                            <?php if (isset($errors['hora_termino'])): ?><div class="invalid-feedback"><?= View::e($errors['hora_termino']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="aula">Aula</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-door-open"></i></span>
                            <input class="form-control <?= isset($errors['aula']) ? 'is-invalid' : '' ?>" id="aula" name="aula" value="<?= View::e($clase['aula'] ?? '') ?>" placeholder="Ej. C9">
                            <?php if (isset($errors['aula'])): ?><div class="invalid-feedback"><?= View::e($errors['aula']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="numero_horas">Nro. de horas</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hourglass-split"></i></span>
                            <input type="number" min="1" max="12" class="form-control <?= isset($errors['numero_horas']) ? 'is-invalid' : '' ?>" id="numero_horas" name="numero_horas" value="<?= View::e($clase['numero_horas'] ?? '') ?>" placeholder="Ej. 2">
                            <?php if (isset($errors['numero_horas'])): ?><div class="invalid-feedback"><?= View::e($errors['numero_horas']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="firma">Firma inicio</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pen"></i></span>
                            <input class="form-control" id="firma" name="firma" value="<?= View::e($clase['firma'] ?? '') ?>" placeholder="Firma de inicio">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="firma_termino">Firma término</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pen"></i></span>
                            <input class="form-control" id="firma_termino" name="firma_termino" value="<?= View::e($clase['firma_termino'] ?? '') ?>" placeholder="Firma de término">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="observaciones">Observaciones</label>
                        <textarea class="form-control" id="observaciones" name="observaciones" rows="4" placeholder="Escribe observaciones si corresponde"><?= View::e($clase['observaciones'] ?? '') ?></textarea>
                    </div>

                    <div class="col-12">
                        <div class="border rounded-3 p-3 bg-light d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <div class="fw-semibold">Justificacion de permiso</div>
                                <small class="text-secondary">Si necesitas justificar una ausencia o permiso, usa el formulario independiente.</small>
                            </div>
                            <a class="btn btn-outline-primary" href="/justificaciones/crear">
                                <i class="bi bi-file-earmark-plus me-1"></i> Ir a justificacion
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-0 px-4 px-lg-5 pb-4 pb-lg-5">
                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                    <a class="btn btn-light border" href="/clases">
                        <i class="bi bi-x-circle me-1"></i> Cancelar
                    </a>
                    <button class="btn btn-primary px-4" type="submit" <?= (!$docentes || $workingHoursBlocked) ? 'disabled' : '' ?>>
                        <i class="bi bi-save me-1"></i> Guardar clase
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const docenteSelect = document.getElementById('docente_id');
    const asignaturaInput = document.getElementById('asignatura');
    const aulaInput = document.getElementById('aula');
    const horaInicio = document.getElementById('hora_inicio');
    const horaTermino = document.getElementById('hora_termino');
    const numeroHoras = document.getElementById('numero_horas');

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

    horaInicio.addEventListener('change', calculateHours);
    horaTermino.addEventListener('change', calculateHours);

    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', (e) => {
            const errors = [];
            if (!docenteSelect.value) errors.push("Debe seleccionar un docente.");
            if (!asignaturaInput.value.trim()) errors.push("La asignatura es obligatoria.");
            if (!document.getElementById('fecha').value) errors.push("La fecha es obligatoria.");
            if (!horaInicio.value) errors.push("La hora de inicio es obligatoria.");
            if (!horaTermino.value) errors.push("La hora de término es obligatoria.");
            else if (horaInicio.value && horaInicio.value >= horaTermino.value) errors.push("La hora de término debe ser posterior a la hora de inicio.");
            if (!aulaInput.value.trim()) errors.push("El aula es obligatoria.");
            if (!numeroHoras.value) errors.push("El número de horas es obligatorio.");
            else { const hrs = parseInt(numeroHoras.value, 10); if (hrs < 1 || hrs > 12) errors.push("El número de horas debe estar entre 1 y 12."); }

            if (errors.length > 0) {
                e.preventDefault();
                Swal.fire({ icon: 'error', title: 'Errores de validación', html: `<div class="text-start">${errors.map(e => "• " + e).join("<br>")}</div>`, confirmButtonColor: '#dc3545', customClass: { popup: 'rounded-4 border-0 shadow-lg', confirmButton: 'btn btn-danger px-4 py-2' } });
            }
        });
    }
</script>
