<?php

use App\Core\View;

$dias = [
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miercoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sabado',
    7 => 'Domingo',
];

$diaDesdeFecha = static function (?string $fecha) use ($dias): string {
    if (!$fecha) {
        return '';
    }

    $timestamp = strtotime($fecha);
    return $timestamp ? ($dias[(int) date('N', $timestamp)] ?? '') : '';
};

$formAction = $editingId ? '/admin/horas-dictadas/' . $editingId : '/admin/horas-dictadas';
$submitLabel = $editingId ? 'Actualizar horas' : 'Guardar horas';
$submitIcon = $editingId ? 'bi-check2-circle' : 'bi-save';

?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><i class="bi bi-clock-history me-2 text-primary"></i>Administrar Horas</h1>
        <p class="text-secondary mb-0">Gestión de horas dictadas. Edita, elimina o registra nuevas horas.</p>
    </div>
    <div class="d-flex flex-column flex-sm-row gap-2">
        <?php if ($editingId): ?>
            <a class="btn btn-outline-primary shadow-sm" href="/admin/horas-dictadas">
                <i class="bi bi-plus-circle me-1"></i> Nuevo registro
            </a>
            <!-- Botón para reabrir el modal de edición si el usuario lo cierra -->
            <button class="btn btn-primary shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#formModal">
                <i class="bi bi-pencil-square me-1"></i> Ver Formulario de Edición
            </button>
        <?php else: ?>
            <button class="btn btn-primary shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#formModal">
                <i class="bi bi-plus-circle me-1"></i> Registrar Horas
            </button>
        <?php endif; ?>
    </div>
</div>

<?php if (!$docentes): ?>
    <div class="border border-warning-subtle bg-warning-subtle text-warning-emphasis rounded-3 p-3 shadow-sm">
        <i class="bi bi-exclamation-triangle me-1"></i>
        Primero registra un docente para poder administrar horas dictadas.
    </div>
<?php endif; ?>

<?php if (isset($errors['duplicate'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'warning',
                title: 'Conflicto de registro',
                html: <?= json_encode($errors['duplicate']) ?>,
                confirmButtonColor: '#dc3545',
                iconColor: '#dc3545',
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'btn btn-danger px-4 py-2'
                }
            });
        });
    </script>
<?php endif; ?>

<!-- Modal Formulario -->
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true" <?= ($editingId || !empty($errors)) ? 'data-auto-open="true"' : '' ?>>
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <form method="post" action="<?= View::e($formAction) ?>">
                <?php if ($editingId): ?>
                    <input type="hidden" name="_method" value="PUT">
                <?php endif; ?>
                
                <div class="modal-header border-bottom-0 pt-4 px-4 pb-0">
                    <h5 class="modal-title fw-bold fs-4" id="formModalLabel">
                        <i class="bi <?= $editingId ? 'bi-pencil-square' : 'bi-plus-circle' ?> me-2 text-primary"></i>
                        <?= $editingId ? 'Editar registro seleccionado' : 'Nuevo registro de horas' ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                
                <div class="modal-body p-4 bg-white">
                    <p class="text-secondary mb-4">Completa los datos de la clase. El día se calcula automáticamente según la fecha seleccionada.</p>
                    
                    <div class="row g-3 mb-4 bg-light p-3 rounded-3 border">
                        <div class="col-lg-5">
                            <label class="form-label fw-semibold" for="docente_id">Docente</label>
                            <select class="form-select <?= isset($errors['docente_id']) ? 'is-invalid' : '' ?>" id="docente_id" name="docente_id">
                                <option value="">Seleccionar docente</option>
                                <?php foreach ($docentes as $docente): ?>
                                    <option value="<?= View::e((string) $docente['id']) ?>" <?= (string) ($clase['docente_id'] ?? '') === (string) $docente['id'] ? 'selected' : '' ?>>
                                        <?= View::e($docente['apellidos'] . ', ' . $docente['nombres']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['docente_id'])): ?><div class="invalid-feedback d-block"><?= View::e($errors['docente_id']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-lg-5">
                            <label class="form-label fw-semibold" for="asignatura">Asignatura</label>
                            <input class="form-control <?= isset($errors['asignatura']) ? 'is-invalid' : '' ?>" id="asignatura" name="asignatura" value="<?= View::e($clase['asignatura'] ?? '') ?>" placeholder="Ej. Álgebra">
                            <?php if (isset($errors['asignatura'])): ?><div class="invalid-feedback"><?= View::e($errors['asignatura']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label fw-semibold" for="aula">Aula</label>
                            <input class="form-control <?= isset($errors['aula']) ? 'is-invalid' : '' ?>" id="aula" name="aula" value="<?= View::e($clase['aula'] ?? '') ?>" placeholder="Ej. C9">
                            <?php if (isset($errors['aula'])): ?><div class="invalid-feedback"><?= View::e($errors['aula']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table report-table align-middle mb-0 admin-hours-form">
                            <thead>
                                <tr>
                                    <th>Día</th>
                                    <th>Tema desarrollado</th>
                                    <th>Fecha</th>
                                    <th>Hora inicio</th>
                                    <th>Firma inicio</th>
                                    <th>Hora término</th>
                                    <th>Firma término</th>
                                    <th>Nro. horas</th>
                                    <th>Observaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="min-width:120px">
                                        <input class="form-control text-center fw-semibold bg-light" id="dia_preview" value="<?= View::e($diaDesdeFecha($clase['fecha'] ?? null)) ?>" readonly>
                                    </td>
                                    <td style="min-width:220px">
                                        <input class="form-control" id="tema" name="tema" value="<?= View::e($clase['tema'] ?? '') ?>" placeholder="Tema dictado">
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
                                    <td style="min-width:130px">
                                        <input type="number" min="1" max="12" class="form-control text-center fw-bold <?= isset($errors['numero_horas']) ? 'is-invalid' : '' ?>" id="numero_horas" name="numero_horas" value="<?= View::e($clase['numero_horas'] ?? '') ?>">
                                        <?php if (isset($errors['numero_horas'])): ?><div class="invalid-feedback d-block"><?= View::e($errors['numero_horas']) ?></div><?php endif; ?>
                                    </td>
                                    <td style="min-width:230px">
                                        <textarea class="form-control" id="observaciones" name="observaciones" rows="1" placeholder="Observaciones"><?= View::e($clase['observaciones'] ?? '') ?></textarea>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="modal-footer bg-light border-0 px-4 py-3">
                    <?php if ($editingId): ?>
                        <a class="btn btn-outline-secondary px-4" href="/admin/horas-dictadas">
                            <i class="bi bi-x-circle me-1"></i> Cancelar edición
                        </a>
                    <?php else: ?>
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Cancelar
                        </button>
                    <?php endif; ?>
                    <button class="btn btn-primary px-4" type="submit" <?= !$docentes ? 'disabled' : '' ?>>
                        <i class="bi <?= $submitIcon ?> me-1"></i> <?= $submitLabel ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card page-card border-0 shadow-sm">
    <div class="card-header bg-white pt-4 px-4 border-bottom-0 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h5 fw-bold mb-1">Registros guardados</h2>
            <p class="text-secondary mb-0">Desde aquí el administrador puede editar o eliminar horas dictadas.</p>
        </div>
    </div>
    <div class="card-body p-3 p-lg-4">
        <div class="table-responsive">
            <table class="table report-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Dia</th>
                        <th>Docente</th>
                        <th>Tema desarrollado</th>
                        <th>Fecha</th>
                        <th>Hora de inicio</th>
                        <th>Firma inicio</th>
                        <th>Hora termino</th>
                        <th>Firma termino</th>
                        <th>Nro. de horas</th>
                        <th>Observaciones</th>
                        <th>JustificaciÃ³n</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$clases): ?>
                        <tr><td colspan="12" class="text-secondary text-center p-4">Aun no hay horas dictadas registradas.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($clases as $registro): ?>
                        <tr class="<?= (string) $editingId === (string) $registro['id'] ? 'table-info' : '' ?>">
                            <td class="fw-semibold"><?= View::e($diaDesdeFecha($registro['fecha'] ?? null)) ?></td>
                            <td>
                                <div class="fw-semibold"><?= View::e($registro['docente'] ?? '') ?></div>
                                <small class="text-secondary"><?= View::e($registro['asignatura'] ?? '') ?><?= ($registro['aula'] ?? '') ? ' / Aula ' . View::e($registro['aula']) : '' ?></small>
                            </td>
                            <td><?= View::e($registro['tema'] ?: $registro['asignatura']) ?></td>
                            <td class="text-center"><?= View::e(date('d/m/Y', strtotime($registro['fecha']))) ?></td>
                            <td class="text-center"><?= View::e(substr((string) $registro['hora_inicio'], 0, 5)) ?></td>
                            <td class="text-center"><?= View::e($registro['firma'] ?? '') ?></td>
                            <td class="text-center"><?= View::e(substr((string) $registro['hora_termino'], 0, 5)) ?></td>
                            <td class="text-center"><?= View::e($registro['firma_termino'] ?? '') ?></td>
                            <td class="text-center fw-bold"><?= View::e((string) $registro['numero_horas']) ?></td>
                            <td><?= View::e($registro['observaciones'] ?? '') ?></td>
                            <td class="text-center">
                                <?php if (!empty($registro['justificacion_motivo']) || !empty($registro['justificacion_archivo_path'])): ?>
                                    <button class="btn btn-sm btn-outline-info btn-view-justificacion"
                                            type="button"
                                            data-dni="<?= View::e($registro['justificacion_dni'] ?? '') ?>"
                                            data-nombres="<?= View::e($registro['justificacion_nombres'] ?? '') ?>"
                                            data-apellidos="<?= View::e($registro['justificacion_apellidos'] ?? '') ?>"
                                            data-telefono="<?= View::e($registro['justificacion_telefono'] ?? '') ?>"
                                            data-motivo="<?= View::e($registro['justificacion_motivo'] ?? '') ?>"
                                            data-clase="<?= View::e($registro['justificacion_clase'] ?? '') ?>"
                                            data-aula="<?= View::e($registro['justificacion_aula'] ?? '') ?>"
                                            data-archivo="<?= View::e($registro['justificacion_archivo_nombre'] ?? '') ?>"
                                            data-url="/admin/justificaciones/<?= View::e((string) $registro['id']) ?>/archivo">
                                        <i class="bi bi-file-earmark-text me-1"></i> Ver
                                    </button>
                                <?php else: ?>
                                    <span class="text-secondary small">Sin archivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="/admin/horas-dictadas/<?= View::e((string) $registro['id']) ?>/editar">
                                        <i class="bi bi-pencil-square me-1"></i> Editar
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger btn-delete-hora"
                                            type="button"
                                            data-id="<?= View::e((string) $registro['id']) ?>"
                                            data-docente="<?= View::e($registro['docente'] ?? '') ?>"
                                            data-fecha="<?= View::e(date('d/m/Y', strtotime($registro['fecha']))) ?>"
                                            data-horas="<?= View::e((string) $registro['numero_horas']) ?>">
                                        <i class="bi bi-trash me-1"></i> Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fechaInput = document.getElementById('fecha');
        const diaPreview = document.getElementById('dia_preview');
        const horaInicio = document.getElementById('hora_inicio');
        const horaTermino = document.getElementById('hora_termino');
        const numeroHoras = document.getElementById('numero_horas');
        const dias = ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];

        function updateDayPreview() {
            if (!fechaInput.value) {
                diaPreview.value = '';
                return;
            }

            const date = new Date(`${fechaInput.value}T00:00:00`);
            diaPreview.value = dias[date.getDay()] || '';
        }

        function minutesFromTime(value) {
            if (!value) {
                return null;
            }

            const [hours, minutes] = value.split(':').map(Number);
            return (hours * 60) + minutes;
        }

        function calculateHours() {
            const start = minutesFromTime(horaInicio.value);
            const end = minutesFromTime(horaTermino.value);

            if (start === null || end === null || end <= start) {
                return;
            }

            numeroHoras.value = Math.max(1, Math.ceil((end - start) / 50));
        }

        fechaInput.addEventListener('change', updateDayPreview);
        horaInicio.addEventListener('change', calculateHours);
        horaTermino.addEventListener('change', calculateHours);
        updateDayPreview();

        /* ── Alerta de confirmación para eliminar con SweetAlert2 ── */
        function escapeHtml(value) {
            return String(value || '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        document.querySelectorAll('.btn-view-justificacion').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const fileLink = this.dataset.archivo
                    ? `<a class="btn btn-primary mt-3" href="${this.dataset.url}" target="_blank" rel="noopener">
                           <i class="bi bi-box-arrow-up-right me-1"></i> Ver / descargar archivo
                       </a>`
                    : '<span class="badge text-bg-secondary mt-3">Sin archivo adjunto</span>';

                Swal.fire({
                    title: 'Justificacion de permiso',
                    html: `
                        <div class="text-start">
                            <div class="row g-2">
                                <div class="col-sm-4"><strong>DNI:</strong><br>${escapeHtml(this.dataset.dni)}</div>
                                <div class="col-sm-8"><strong>Nombres y apellidos:</strong><br>${escapeHtml(this.dataset.nombres)} ${escapeHtml(this.dataset.apellidos)}</div>
                                <div class="col-sm-4"><strong>Telefono:</strong><br>${escapeHtml(this.dataset.telefono)}</div>
                                <div class="col-sm-5"><strong>Clase a dictar:</strong><br>${escapeHtml(this.dataset.clase)}</div>
                                <div class="col-sm-3"><strong>Aula:</strong><br>${escapeHtml(this.dataset.aula)}</div>
                                <div class="col-12"><strong>Motivo de permiso:</strong><br>${escapeHtml(this.dataset.motivo)}</div>
                                <div class="col-12"><strong>Archivo:</strong><br>${escapeHtml(this.dataset.archivo || 'Sin archivo')}</div>
                            </div>
                            ${fileLink}
                        </div>`,
                    width: 760,
                    confirmButtonText: 'Cerrar',
                    confirmButtonColor: 'var(--cpu-navy)',
                    customClass: {
                        popup: 'rounded-4 border-0 shadow-lg',
                        confirmButton: 'btn btn-primary px-4'
                    }
                });
            });
        });

        document.querySelectorAll('.btn-delete-hora').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const docente = this.dataset.docente;
                const fecha = this.dataset.fecha;
                const horas = this.dataset.horas;

                Swal.fire({
                    title: '¿Confirmar eliminación?',
                    html: `<p class="mb-3">¿Estás seguro de que deseas eliminar este registro de horas dictadas? Esta acción no se puede deshacer.</p>
                           <div class="p-3 rounded text-start" style="background: #f9fafb; border: 1px solid #e5e7eb; font-size: 0.9rem; color: #374151;">
                               <strong>Docente:</strong> ${docente}<br>
                               <strong>Fecha:</strong> ${fecha}<br>
                               <strong>Horas:</strong> ${horas} hora(s)
                           </div>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'post';
                        form.action = '/admin/horas-dictadas/' + id;
                        
                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';
                        
                        form.appendChild(methodInput);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            });
        });

        /* ── Auto-abrir modal de formulario si hay errores o estamos editando ── */
        const formModalEl = document.getElementById('formModal');
        if (formModalEl && formModalEl.dataset.autoOpen === 'true') {
            const formModal = new bootstrap.Modal(formModalEl);
            formModal.show();
        }
    });
</script>
