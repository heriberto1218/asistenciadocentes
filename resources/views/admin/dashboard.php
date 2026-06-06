<?php

use App\Core\View;

$title = 'Panel de Administración';

$mesesNombres = [
    '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
    '05' => 'Mayo',  '06' => 'Junio',   '07' => 'Julio',  '08' => 'Agosto',
    '09' => 'Setiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre',
];

$mesNombreActual = $mesesNombres[date('m')] ?? date('F');
$dias = [1 => 'Lun', 2 => 'Mar', 3 => 'Mie', 4 => 'Jue', 5 => 'Vie', 6 => 'Sab', 7 => 'Dom'];
?>

<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="section-title">Administración</span>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-speedometer2 me-1"></i> Panel de Administración
            </h1>
            <p class="text-secondary mb-0">Bienvenido, <?= View::e($_SESSION['user']['email']); ?></p>
        </div>
        <div>
            <span class="badge text-bg-info fs-6 px-3 py-2">
                <i class="bi bi-calendar3 me-1"></i> <?= $mesNombreActual ?> <?= date('Y') ?>
            </span>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(4,95,214,.1);">
                    <i class="bi bi-people-fill fs-4" style="color:var(--cpu-blue)"></i>
                </div>
                <div>
                    <div class="text-secondary small">Docentes</div>
                    <div class="h3 mb-0 fw-bold"><?= $totalDocentes ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(33,27,120,.1);">
                    <i class="bi bi-journal-bookmark-fill fs-4" style="color:var(--cpu-navy)"></i>
                </div>
                <div>
                    <div class="text-secondary small">Clases Registradas</div>
                    <div class="h3 mb-0 fw-bold"><?= $totalClases ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(18,217,239,.12);">
                    <i class="bi bi-clock-fill fs-4" style="color:var(--cpu-cyan)"></i>
                </div>
                <div>
                    <div class="text-secondary small">Horas Totales</div>
                    <div class="h3 mb-0 fw-bold"><?= number_format($totalHoras, 0) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100" style="border-left:4px solid var(--cpu-cyan);">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(18,217,239,.18);">
                    <i class="bi bi-calendar-check-fill fs-4" style="color:#0bbfd3"></i>
                </div>
                <div>
                    <div class="text-secondary small">Horas <?= $mesNombreActual ?></div>
                    <div class="h3 mb-0 fw-bold" style="color:var(--cpu-blue)"><?= $horasMesActual ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Top Docentes -->
    <div class="col-lg-7">
        <div class="card page-card h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-trophy me-2" style="color:var(--cpu-blue)"></i>Top Docentes por Horas
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($topDocentes)): ?>
                    <p class="text-secondary text-center py-3">
                        <i class="bi bi-info-circle me-1"></i> No hay datos registrados aún.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:35px">#</th>
                                    <th>Docente</th>
                                    <th class="text-center">Clases</th>
                                    <th class="text-center">Horas</th>
                                    <th style="width:50px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topDocentes as $i => $doc): ?>
                                    <tr>
                                        <td>
                                            <?php if ($i === 0): ?>
                                                <span class="badge rounded-pill" style="background:linear-gradient(135deg,#f59e0b,#f97316);font-size:.85rem;">1</span>
                                            <?php elseif ($i === 1): ?>
                                                <span class="badge rounded-pill bg-secondary" style="font-size:.85rem;">2</span>
                                            <?php elseif ($i === 2): ?>
                                                <span class="badge rounded-pill" style="background:#cd7f32;font-size:.85rem;">3</span>
                                            <?php else: ?>
                                                <span class="text-muted"><?= $i + 1 ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-semibold"><?= View::e($doc['apellidos'] . ', ' . $doc['nombres']) ?></div>
                                            <small class="text-secondary"><?= View::e($doc['especialidad'] ?? '') ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge text-bg-light border"><?= $doc['total_clases'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge text-bg-info fw-bold px-3"><?= $doc['total_horas'] ?>h</span>
                                        </td>
                                        <td>
                                            <a href="/admin/docentes/<?= $doc['id'] ?>" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Panel derecho: Accesos rápidos + Últimas clases -->
    <div class="col-lg-5">
        <!-- Accesos Rápidos -->
        <div class="card page-card mb-4">
            <div class="card-header border-bottom-0 pt-4 px-4" style="background:var(--cpu-navy);border-radius:8px 8px 0 0;">
                <h5 class="mb-0 text-white fw-bold">
                    <i class="bi bi-lightning-charge me-2"></i>Accesos Rápidos
                </h5>
            </div>
            <div class="card-body p-3">
                <div class="d-grid gap-2">
                    <a href="/admin/horas-dictadas" class="btn btn-primary">
                        <i class="bi bi-pencil-square me-1"></i> Administrar Horas Dictadas
                    </a>
                    <a href="/admin/reportes/horas-docentes" class="btn btn-primary">
                        <i class="bi bi-bar-chart-line me-1"></i> Reporte de Horas por Docente
                    </a>
                    <a href="/admin/reportes/horas-docentes/excel" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i> Exportar Horas (Excel)
                    </a>
                    <a href="/clases/exportar-excel" class="btn btn-success">
                        <i class="bi bi-download me-1"></i> Exportar Clases (Excel)
                    </a>
                    <div class="d-flex gap-2">
                        <a href="/docentes" class="btn btn-outline-primary flex-fill">
                            <i class="bi bi-person-badge me-1"></i> Docentes
                        </a>
                        <a href="/clases" class="btn btn-outline-primary flex-fill">
                            <i class="bi bi-journal-text me-1"></i> Clases
                        </a>
                    </div>
                    <div class="border-top pt-2 mt-2">
                        <form method="POST" action="/admin/settings/toggle-working-hours">
                            <button type="submit" class="btn btn-<?= $workingHoursEnabled ? 'warning' : 'outline-secondary' ?> w-100 mb-2">
                                <i class="bi bi-clock-history me-1"></i>
                                Horario laborable: <?= $workingHoursEnabled ? 'ACTIVADO' : 'DESACTIVADO' ?>
                            </button>
                        </form>
                        <form method="POST" action="/admin/settings/update-working-hours" class="row g-1">
                            <div class="col-5">
                                <input type="time" class="form-control form-control-sm" name="working_hours_start" value="<?= View::e($workingHoursStart) ?>">
                            </div>
                            <div class="col-1 text-center d-flex align-items-center justify-content-center text-secondary fw-bold">
                                &ndash;
                            </div>
                            <div class="col-5">
                                <input type="time" class="form-control form-control-sm" name="working_hours_end" value="<?= View::e($workingHoursEnd) ?>">
                            </div>
                            <div class="col-1">
                                <button class="btn btn-sm btn-outline-primary w-100" title="Guardar horario">
                                    <i class="bi bi-check"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Últimas Clases -->
        <div class="card page-card mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2" style="color:var(--cpu-blue)"></i>Últimas Clases
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($ultimasClases)): ?>
                    <p class="text-secondary text-center py-3">
                        <i class="bi bi-info-circle me-1"></i> No hay clases registradas aún.
                    </p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($ultimasClases as $clase): ?>
                            <div class="list-group-item px-0 border-start-0 border-end-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold" style="font-size:.9rem;"><?= View::e($clase['docente']) ?></div>
                                        <small class="text-secondary"><?= View::e($clase['asignatura']) ?></small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge text-bg-info"><?= $clase['numero_horas'] ?>h</span>
                                        <div class="text-muted" style="font-size:.75rem;"><?= date('d/m/Y', strtotime($clase['fecha'])) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Últimas Justificaciones -->
        <div class="card page-card">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-file-earmark-text me-2" style="color:#ef4444;"></i>Justificaciones Pendientes
                    <?php if ($totalNotificaciones > 0): ?>
                        <span class="badge bg-danger ms-2"><?= $totalNotificaciones ?></span>
                    <?php endif; ?>
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($notificaciones)): ?>
                    <p class="text-secondary text-center py-3">
                        <i class="bi bi-check-circle me-1"></i> No hay justificaciones pendientes.
                    </p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($notificaciones, 0, 5) as $notif): ?>
                            <div class="list-group-item px-0 border-start-0 border-end-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold" style="font-size:.85rem;"><?= View::e($notif['docente'] ?? 'Docente') ?></div>
                                        <small class="text-secondary"><?= View::e($notif['mensaje'] ?? '') ?></small>
                                        <div class="text-muted mt-1" style="font-size:.7rem;"><?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($notificaciones) > 5): ?>
                        <div class="text-center mt-3">
                            <a href="/admin/horas-dictadas" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i> Ver todas en Administrar Horas
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
