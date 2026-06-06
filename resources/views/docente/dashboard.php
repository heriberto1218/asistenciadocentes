<?php

use App\Core\View;

$title = 'Panel del Docente';

$nombres = $_SESSION['user']['docente_nombres'] ?? '';
$apellidos = $_SESSION['user']['docente_apellidos'] ?? '';

$mesesNombres = [
    '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
    '05' => 'Mayo',  '06' => 'Junio',   '07' => 'Julio',  '08' => 'Agosto',
    '09' => 'Setiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre',
];
$mesNombreActual = $mesesNombres[date('m')] ?? date('F');
?>
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="section-title">Panel Docente</span>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </h1>
            <p class="text-secondary mb-0">Bienvenido, <?= View::e($nombres) ?> <?= View::e($apellidos) ?></p>
        </div>
        <div>
            <span class="badge fs-6 px-3 py-2" style="background: linear-gradient(135deg, #059669, #0891b2); color: white;">
                <i class="bi bi-calendar3 me-1"></i> <?= $mesNombreActual ?> <?= date('Y') ?>
            </span>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(5,150,105,.1);">
                    <i class="bi bi-journal-bookmark-fill fs-4" style="color:#059669"></i>
                </div>
                <div>
                    <div class="text-secondary small">Mis Clases</div>
                    <div class="h3 mb-0 fw-bold"><?= $totalClases ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(8,145,178,.1);">
                    <i class="bi bi-clock-fill fs-4" style="color:#0891b2"></i>
                </div>
                <div>
                    <div class="text-secondary small">Horas Totales</div>
                    <div class="h3 mb-0 fw-bold"><?= number_format($totalHoras, 0) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(5,150,105,.12);">
                    <i class="bi bi-calendar-check-fill fs-4" style="color:#059669"></i>
                </div>
                <div>
                    <div class="text-secondary small">Horas este Mes</div>
                    <div class="h3 mb-0 fw-bold"><?= $horasMes ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card page-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(8,145,178,.12);">
                    <i class="bi bi-book fs-4" style="color:#0891b2"></i>
                </div>
                <div>
                    <div class="text-secondary small">Asignaturas</div>
                    <div class="h3 mb-0 fw-bold"><?= $totalAsignaturas ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card page-card h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2" style="color:#059669"></i>Últimas Clases Registradas
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($ultimasClases)): ?>
                    <p class="text-secondary text-center py-3">
                        <i class="bi bi-info-circle me-1"></i> No tienes clases registradas aún.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Asignatura</th>
                                    <th>Tema</th>
                                    <th class="text-center">Fecha</th>
                                    <th class="text-center">Horas</th>
                                    <th class="text-center">Aula</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimasClases as $clase): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= View::e($clase['asignatura']) ?></td>
                                        <td><small class="text-secondary"><?= View::e($clase['tema'] ?? '-') ?></small></td>
                                        <td class="text-center"><?= date('d/m/Y', strtotime($clase['fecha'])) ?></td>
                                        <td class="text-center"><span class="badge" style="background:#059669;"><?= $clase['numero_horas'] ?>h</span></td>
                                        <td class="text-center"><?= View::e($clase['aula']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-end">
                        <a href="/docente/mis-clases" class="btn btn-sm" style="background: linear-gradient(135deg, #059669, #0891b2); color: white;">
                            <i class="bi bi-eye me-1"></i> Ver todas mis clases
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card page-card mb-4">
            <div class="card-header border-bottom-0 pt-4 px-4" style="background: linear-gradient(135deg, #059669, #0891b2); border-radius: 8px 8px 0 0;">
                <h5 class="mb-0 text-white fw-bold">
                    <i class="bi bi-lightning-charge me-2"></i>Accesos Rápidos
                </h5>
            </div>
            <div class="card-body p-3">
                <div class="d-grid gap-2">
                    <a href="/docente/mis-clases" class="btn btn-primary py-2">
                        <i class="bi bi-journal-text me-1"></i> Mis Clases Registradas
                    </a>
                    <a href="/docente/mi-perfil" class="btn btn-primary py-2">
                        <i class="bi bi-person me-1"></i> Mi Perfil
                    </a>
                    <a href="/clases/crear" class="btn py-2" style="background: linear-gradient(135deg, #059669, #0891b2); color: white;">
                        <i class="bi bi-clock-history me-1"></i> Registrar Nueva Clase
                    </a>
                    <a href="/justificaciones/crear" class="btn py-2" style="background: linear-gradient(135deg, #059669, #0891b2); color: white;">
                        <i class="bi bi-file-earmark-text me-1"></i> Justificar Permiso
                    </a>
                </div>
            </div>
        </div>

        <?php if (!empty($horasPorMes)): ?>
        <div class="card page-card">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-graph-up me-2" style="color:#059669"></i>Horas por Mes
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="list-group list-group-flush">
                    <?php foreach ($horasPorMes as $item): ?>
                        <?php
                            $parts = explode('-', $item['periodo']);
                            $label = $mesesNombres[$parts[1]] . ' ' . $parts[0];
                        ?>
                        <div class="list-group-item px-0 border-start-0 border-end-0 d-flex justify-content-between align-items-center">
                            <span><?= $label ?></span>
                            <span class="badge fs-6 px-3 py-1" style="background:#059669;"><?= $item['total'] ?>h</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
