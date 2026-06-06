<?php

use App\Core\View;

$title = 'Mi Perfil';
?>
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="section-title">Panel Docente</span>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-person me-1"></i> Mi Perfil
            </h1>
            <p class="text-secondary mb-0">Información personal y estadísticas</p>
        </div>
        <div class="d-flex gap-2">
            <a href="/docente/dashboard" class="btn btn-outline-secondary">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card page-card">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person-badge me-2" style="color:#059669"></i>Datos Personales
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width:64px;height:64px;background:linear-gradient(135deg, #059669, #0891b2);font-size:1.5rem;">
                        <?= strtoupper(substr($docente['nombres'], 0, 1)) . strtoupper(substr($docente['apellidos'], 0, 1)) ?>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1"><?= View::e($docente['nombres']) ?> <?= View::e($docente['apellidos']) ?></h4>
                        <span class="badge" style="background:#059669;">Docente</span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">DNI</label>
                        <p class="fw-semibold mb-0"><?= View::e($docente['dni']) ?></p>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">Correo</label>
                        <p class="fw-semibold mb-0"><?= View::e($docente['correo'] ?? '-') ?></p>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">Teléfono</label>
                        <p class="fw-semibold mb-0"><?= View::e($docente['telefono'] ?? '-') ?></p>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">Especialidad</label>
                        <p class="fw-semibold mb-0"><?= View::e($docente['especialidad'] ?? '-') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card page-card h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-bar-chart-line me-2" style="color:#059669"></i>Estadísticas
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row g-3">
                    <div class="col-sm-4">
                        <div class="card text-center border-0" style="background:rgba(5,150,105,.06);">
                            <div class="card-body py-4">
                                <div class="h2 fw-bold" style="color:#059669;"><?= $totalClases ?></div>
                                <div class="text-muted small">Total Clases</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card text-center border-0" style="background:rgba(8,145,178,.06);">
                            <div class="card-body py-4">
                                <div class="h2 fw-bold" style="color:#0891b2;"><?= $totalHoras ?></div>
                                <div class="text-muted small">Horas Dictadas</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card text-center border-0" style="background:rgba(5,150,105,.06);">
                            <div class="card-body py-4">
                                <div class="h2 fw-bold" style="color:#059669;"><?= $totalAsignaturas ?></div>
                                <div class="text-muted small">Asignaturas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
