<?php

use App\Core\View;

$title = 'Reporte de Horas por Docente';

$monthNames = [
    '01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr',
    '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
    '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic',
];

$monthNamesFull = [
    '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
    '05' => 'Mayo',  '06' => 'Junio',   '07' => 'Julio',  '08' => 'Agosto',
    '09' => 'Setiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre',
];
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <span class="section-title">Administración / Reportes</span>
        <h1 class="h3 fw-bold mb-1">
            <i class="bi bi-bar-chart-line me-1"></i> Horas Trabajadas por Docente
        </h1>
        <p class="text-secondary mb-0">Desglose detallado de horas por docente y mes. Click en un docente para ver su detalle completo.</p>
    </div>
    <div class="d-flex flex-column flex-sm-row gap-2">
        <a href="/admin/reportes/horas-docentes/excel" class="btn btn-success fw-bold">
            <i class="bi bi-file-earmark-excel me-1"></i> Exportar Excel
        </a>
        <a href="/admin/dashboard" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Resumen General -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat p-3 shadow-sm">
            <div class="text-secondary small">Total de Docentes</div>
            <div class="h4 mb-0 fw-bold"><?= count($docentes) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat p-3 shadow-sm">
            <div class="text-secondary small">Períodos Registrados</div>
            <div class="h4 mb-0 fw-bold"><?= count($meses) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat p-3 shadow-sm">
            <div class="text-secondary small">Horas Totales</div>
            <?php $horasTotal = array_sum(array_map(function($d) { return $d['total']; }, $docentes)); ?>
            <div class="h4 mb-0 fw-bold" style="color:var(--cpu-blue)"><?= $horasTotal ?> horas</div>
        </div>
    </div>
</div>

<!-- Buscador -->
<div class="mb-3">
    <form method="GET" action="/admin/reportes/horas-docentes" class="d-flex gap-2">
        <div class="input-group" style="max-width:400px;">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input class="form-control" type="search" name="search" placeholder="Buscar docente por nombre o apellido" value="<?= View::e($search ?? '') ?>">
            <?php if (!empty($search)): ?>
                <a class="btn btn-outline-secondary" href="/admin/reportes/horas-docentes">
                    <i class="bi bi-x-lg"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Tabla principal -->
<div class="card page-card">
    <div class="card-body p-3 p-lg-4">
        <?php if (empty($docentes)): ?>
            <div class="text-center py-4">
                <i class="bi bi-inbox display-5 text-secondary d-block mb-2"></i>
                <p class="text-secondary"><?= $search ? 'No se encontraron docentes con ese criterio.' : 'No hay datos de clases registrados aún.' ?></p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="border:1px solid #dee2e6;">
                <thead>
                    <tr style="background:var(--cpu-navy);color:#fff;">
                        <th style="min-width:200px;padding:.75rem 1rem;">Docente</th>
                        <?php foreach ($meses as $mes): ?>
                            <th class="text-center" style="padding:.75rem .5rem;">
                                <?php
                                    list($year, $month) = explode('-', $mes);
                                    echo $monthNames[$month] . ' ' . substr($year, -2);
                                ?>
                            </th>
                        <?php endforeach; ?>
                        <th class="text-center" style="background:var(--cpu-blue);padding:.75rem .5rem;min-width:80px;">
                            <strong>Total</strong>
                        </th>
                        <th class="text-center" style="padding:.75rem .5rem;width:70px;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($docentes as $docenteKey => $docente): ?>
                        <tr>
                            <td style="padding:.6rem 1rem;">
                                <a href="/admin/docentes/<?= $docente['id'] ?>" class="text-decoration-none text-dark fw-semibold d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle" style="color:var(--cpu-blue)"></i>
                                    <?= View::e($docente['apellidos'] . ', ' . $docente['nombres']) ?>
                                </a>
                            </td>
                            <?php foreach ($meses as $mes): ?>
                                <td class="text-center" style="padding:.6rem .5rem;">
                                    <?php
                                        $horas = $docente['horas'][$mes] ?? 0;
                                        if ($horas > 0) {
                                            echo '<span class="badge text-bg-light border fw-semibold">' . $horas . '</span>';
                                        } else {
                                            echo '<span class="text-muted">—</span>';
                                        }
                                    ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="text-center" style="background:rgba(18,217,239,.12);padding:.6rem .5rem;">
                                <strong class="fs-6"><?= $docente['total'] ?></strong>
                            </td>
                            <td class="text-center" style="padding:.6rem .5rem;">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="/admin/docentes/<?= $docente['id'] ?>" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="/admin/docentes/<?= $docente['id'] ?>/excel" class="btn btn-sm btn-outline-success" title="Exportar Excel">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:#f8fafc;">
                        <td class="fw-bold text-end" style="padding:.75rem 1rem;">TOTALES</td>
                        <?php foreach ($meses as $mes): ?>
                            <td class="text-center fw-bold" style="padding:.75rem .5rem;">
                                <?php
                                    $totalMes = 0;
                                    foreach ($docentes as $d) {
                                        $totalMes += $d['horas'][$mes] ?? 0;
                                    }
                                    echo $totalMes > 0 ? $totalMes : '—';
                                ?>
                            </td>
                        <?php endforeach; ?>
                        <td class="text-center fw-bold fs-5" style="background:rgba(18,217,239,.2);padding:.75rem .5rem;">
                            <?= $horasTotal ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
