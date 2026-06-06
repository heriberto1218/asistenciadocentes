<?php

use App\Core\View;

?>
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="section-title">Justificacion</span>
                <h1 class="h3 fw-bold mb-1">Registrar justificacion de permiso</h1>
                <p class="text-secondary mb-0">Informa si asistiras a dictar clase o solicita un permiso justificado.</p>
            </div>
            <div class="d-flex gap-2">
                <?php if (!\App\Http\Middleware\AuthMiddleware::isAuthenticated()): ?>
                <a class="btn btn-outline-secondary" href="/docentes/crear">
                    <i class="bi bi-person-plus me-1"></i> Nuevo docente
                </a>
                <?php endif; ?>
                <a class="btn btn-outline-secondary" href="/justificaciones">
                    <i class="bi bi-list me-1"></i> Ver justificaciones
                </a>
            </div>
        </div>

        <?php if (!$docentes): ?>
            <div class="border border-warning-subtle bg-warning-subtle text-warning-emphasis rounded-3 p-3 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Primero registra un docente para poder asociar la justificacion.
            </div>
        <?php endif; ?>

        <form class="card page-card" method="post" action="/justificaciones" enctype="multipart/form-data">
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4">
                    <!-- Docente (opcional) -->
                    <div class="col-lg-6">
                        <label class="form-label fw-semibold" for="docente_id">Docente</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                            <select class="form-control" id="docente_id" name="docente_id">
                                <option value="">Seleccionar docente</option>
                                <?php foreach ($docentes as $docente): ?>
                                    <option value="<?= View::e((string) $docente['id']) ?>"
                                            data-dni="<?= View::e($docente['dni'] ?? '') ?>"
                                            data-nombres="<?= View::e($docente['nombres'] ?? '') ?>"
                                            data-apellidos="<?= View::e($docente['apellidos'] ?? '') ?>"
                                            data-telefono="<?= View::e($docente['telefono'] ?? '') ?>"
                                            <?= (string) ($justificacion['docente_id'] ?? '') === (string) $docente['id'] ? 'selected' : '' ?>>
                                        <?= View::e($docente['apellidos'] . ', ' . $docente['nombres']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <input type="hidden" name="tipo" value="permiso">

                    <!-- Datos personales -->
                    <div class="col-12">
                        <hr class="my-2">
                        <h6 class="fw-bold text-secondary"><i class="bi bi-person me-1"></i> Datos personales</h6>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="dni">DNI <span class="text-danger">*</span></label>
                        <input class="form-control <?= isset($errors['dni']) ? 'is-invalid' : '' ?>" id="dni" name="dni" value="<?= View::e($justificacion['dni'] ?? '') ?>" inputmode="numeric" placeholder="DNI">
                        <?php if (isset($errors['dni'])): ?><div class="invalid-feedback"><?= View::e($errors['dni']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="nombres">Nombres <span class="text-danger">*</span></label>
                        <input class="form-control <?= isset($errors['nombres']) ? 'is-invalid' : '' ?>" id="nombres" name="nombres" value="<?= View::e($justificacion['nombres'] ?? '') ?>" placeholder="Nombres">
                        <?php if (isset($errors['nombres'])): ?><div class="invalid-feedback"><?= View::e($errors['nombres']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="apellidos">Apellidos <span class="text-danger">*</span></label>
                        <input class="form-control <?= isset($errors['apellidos']) ? 'is-invalid' : '' ?>" id="apellidos" name="apellidos" value="<?= View::e($justificacion['apellidos'] ?? '') ?>" placeholder="Apellidos">
                        <?php if (isset($errors['apellidos'])): ?><div class="invalid-feedback"><?= View::e($errors['apellidos']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="telefono">Telefono <span class="text-danger">*</span></label>
                        <input class="form-control <?= isset($errors['telefono']) ? 'is-invalid' : '' ?>" id="telefono" name="telefono" value="<?= View::e($justificacion['telefono'] ?? '') ?>" inputmode="numeric" placeholder="Telefono">
                        <?php if (isset($errors['telefono'])): ?><div class="invalid-feedback"><?= View::e($errors['telefono']) ?></div><?php endif; ?>
                    </div>

                    <!-- Datos de la clase -->
                    <div class="col-12">
                        <hr class="my-2">
                        <h6 class="fw-bold text-secondary"><i class="bi bi-journal-bookmark me-1"></i> Datos de la clase</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="clase_a_dictar">Clase a dictar <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-journal-text"></i></span>
                            <input class="form-control <?= isset($errors['clase_a_dictar']) ? 'is-invalid' : '' ?>" id="clase_a_dictar" name="clase_a_dictar" value="<?= View::e($justificacion['clase_a_dictar'] ?? '') ?>" placeholder="Ej. Ecologia y medio ambiente">
                            <?php if (isset($errors['clase_a_dictar'])): ?><div class="invalid-feedback"><?= View::e($errors['clase_a_dictar']) ?></div><?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="aula">Aula <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-door-open"></i></span>
                            <input class="form-control <?= isset($errors['aula']) ? 'is-invalid' : '' ?>" id="aula" name="aula" value="<?= View::e($justificacion['aula'] ?? '') ?>" placeholder="Ej. C9">
                            <?php if (isset($errors['aula'])): ?><div class="invalid-feedback"><?= View::e($errors['aula']) ?></div><?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="fecha_justificacion">Fecha <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" class="form-control <?= isset($errors['fecha_justificacion']) ? 'is-invalid' : '' ?>" id="fecha_justificacion" name="fecha_justificacion" value="<?= View::e($justificacion['fecha_justificacion'] ?? date('Y-m-d')) ?>">
                            <?php if (isset($errors['fecha_justificacion'])): ?><div class="invalid-feedback"><?= View::e($errors['fecha_justificacion']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <!-- Motivo -->
                    <div class="col-12">
                        <label class="form-label fw-semibold" for="motivo">Motivo <span class="text-danger">*</span></label>
                        <textarea class="form-control <?= isset($errors['motivo']) ? 'is-invalid' : '' ?>" id="motivo" name="motivo" rows="3" placeholder="Describe el motivo"><?= View::e($justificacion['motivo'] ?? '') ?></textarea>
                        <?php if (isset($errors['motivo'])): ?><div class="invalid-feedback"><?= View::e($errors['motivo']) ?></div><?php endif; ?>
                    </div>

                    <!-- Archivo -->
                    <div class="col-12">
                        <label class="form-label fw-semibold" for="archivo">Documento de justificacion <span class="text-danger">*</span></label>
                        <input type="file" class="form-control <?= isset($errors['archivo']) ? 'is-invalid' : '' ?>" id="archivo" name="archivo" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.webp,image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                        <?php if (isset($errors['archivo'])): ?><div class="invalid-feedback"><?= View::e($errors['archivo']) ?></div><?php endif; ?>
                        <div class="form-text">Formatos permitidos: PDF, Word o imagen. Tamano maximo: 8 MB.</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 px-4 px-lg-5 pb-4 pb-lg-5">
                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                    <a class="btn btn-light border" href="/justificaciones">
                        <i class="bi bi-x-circle me-1"></i> Cancelar
                    </a>
                    <button class="btn btn-primary px-4" type="submit">
                        <i class="bi bi-save me-1"></i> Guardar justificacion
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const docenteSelect = document.getElementById('docente_id');

    function fillIfEmpty(id, value) {
        const input = document.getElementById(id);
        if (input && !input.value.trim() && value) {
            input.value = value;
        }
    }

    function syncDatos() {
        const selected = docenteSelect.options[docenteSelect.selectedIndex];
        if (selected) {
            fillIfEmpty('dni', selected.dataset.dni || '');
            fillIfEmpty('nombres', selected.dataset.nombres || '');
            fillIfEmpty('apellidos', selected.dataset.apellidos || '');
            fillIfEmpty('telefono', selected.dataset.telefono || '');
        }
    }

    docenteSelect.addEventListener('change', syncDatos);
});
</script>
