<?php

use App\Core\View;

$title = 'Detalle de Clase';
?>
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="section-title">Panel Docente</span>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-eye me-1"></i> Detalle de Clase
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="/docente/mis-clases" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Volver a Mis Clases
            </a>
        </div>
    </div>
</div>

<div class="card page-card">
    <div class="card-header bg-white border-bottom-0 pt-4 px-4">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-journal-text me-2" style="color:#059669"></i>Información de la Clase
        </h5>
    </div>
    <div class="card-body px-4 pb-4">
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label text-muted small mb-0">Asignatura</label>
                <p class="fw-semibold fs-5 mb-0"><?= View::e($clase['asignatura']) ?></p>
            </div>
            <div class="col-sm-6">
                <label class="form-label text-muted small mb-0">Tema</label>
                <p class="fw-semibold mb-0"><?= View::e($clase['tema'] ?? '-') ?></p>
            </div>
            <div class="col-sm-4">
                <label class="form-label text-muted small mb-0">Fecha</label>
                <p class="fw-semibold mb-0"><?= date('d/m/Y', strtotime($clase['fecha'])) ?></p>
            </div>
            <div class="col-sm-4">
                <label class="form-label text-muted small mb-0">Hora Inicio</label>
                <p class="fw-semibold mb-0"><?= $clase['hora_inicio'] ?></p>
            </div>
            <div class="col-sm-4">
                <label class="form-label text-muted small mb-0">Hora Término</label>
                <p class="fw-semibold mb-0"><?= $clase['hora_termino'] ?></p>
            </div>
            <div class="col-sm-4">
                <label class="form-label text-muted small mb-0">Horas Dictadas</label>
                <p class="fw-semibold mb-0"><span class="badge fs-6 px-3 py-1" style="background:#059669;"><?= $clase['numero_horas'] ?> horas</span></p>
            </div>
            <div class="col-sm-4">
                <label class="form-label text-muted small mb-0">Aula</label>
                <p class="fw-semibold mb-0"><?= View::e($clase['aula']) ?></p>
            </div>
            <div class="col-sm-4">
                <label class="form-label text-muted small mb-0">Observaciones</label>
                <p class="fw-semibold mb-0"><?= View::e($clase['observaciones'] ?? '-') ?></p>
            </div>
        </div>
    </div>
</div>
