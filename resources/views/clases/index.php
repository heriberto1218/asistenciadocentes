<?php

use App\Core\View;
use App\Http\Middleware\AuthMiddleware;

$dias = [
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miercoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sabado',
    7 => 'Domingo',
];

$meses = [
    '01' => 'ENERO',
    '02' => 'FEBRERO',
    '03' => 'MARZO',
    '04' => 'ABRIL',
    '05' => 'MAYO',
    '06' => 'JUNIO',
    '07' => 'JULIO',
    '08' => 'AGOSTO',
    '09' => 'SETIEMBRE',
    '10' => 'OCTUBRE',
    '11' => 'NOVIEMBRE',
    '12' => 'DICIEMBRE',
];

$nombreMes = static function (string $periodo) use ($meses): string {
    $month = substr($periodo, 5, 2);
    return $meses[$month] ?? $periodo;
};

$nombrePeriodo = static function (string $periodo) use ($nombreMes): string {
    return $nombreMes($periodo) . ' ' . substr($periodo, 0, 4);
};

$currentMonth = null;
$isAdmin = AuthMiddleware::isAdmin();

?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <span class="section-title">Control de asistencia</span>
        <h1 class="h3 fw-bold mb-1">Registro de clases dictadas</h1>
        <p class="text-secondary mb-0">Formato mensual con dia, tema desarrollado, horario y total de horas dictadas.</p>
    </div>
    <div class="d-flex flex-column flex-sm-row gap-2">
        <?php if ($isAdmin): ?>
            <div class="btn-group">
                <a class="btn btn-info fw-bold" href="/clases/exportar-excel">
                    <i class="bi bi-file-earmark-excel me-1"></i> Exportar todo
                </a>
                <button type="button" class="btn btn-info dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="visually-hidden">Exportar por mes</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header">Exportar por mes</h6></li>
                    <?php if (empty($mesesRegistrados)): ?>
                        <li><span class="dropdown-item-text text-secondary">Sin meses registrados</span></li>
                    <?php endif; ?>
                    <?php foreach (($mesesRegistrados ?? []) as $mes): ?>
                        <li>
                            <a class="dropdown-item d-flex justify-content-between gap-3" href="/clases/exportar-excel?mes=<?= View::e($mes['periodo']) ?>">
                                <span><?= View::e($nombrePeriodo($mes['periodo'])) ?></span>
                                <small class="text-secondary"><?= View::e((string) $mes['total_horas']) ?> h</small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <a class="btn btn-primary" href="/clases/crear">
            <i class="bi bi-plus-circle me-1"></i> Registrar clase
        </a>
    </div>
</div>



<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat p-3 shadow-sm">
            <div class="text-secondary small">Total <?= $selectedMonth ? 'del mes' : 'general' ?> de horas</div>
            <div class="h3 mb-0 fw-bold"><?= View::e((string) $totalHoras) ?></div>
        </div>
    </div>
    <div class="col-md-8 d-flex align-items-end justify-content-md-end">
        <form class="d-flex gap-2 align-items-end" method="GET" action="/clases">
            <div>
                <label class="form-label small fw-semibold mb-1" for="filterMes">Filtrar por mes</label>
                <select class="form-select" name="mes" id="filterMes" onchange="this.form.submit()">
                    <option value="">Todos los meses</option>
                    <?php foreach (($mesesRegistrados ?? []) as $mes): ?>
                        <option value="<?= View::e($mes['periodo']) ?>" <?= ($selectedMonth ?? '') === $mes['periodo'] ? 'selected' : '' ?>>
                            <?= View::e($nombrePeriodo($mes['periodo'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($selectedMonth): ?>
                <a class="btn btn-outline-secondary" href="/clases">
                    <i class="bi bi-x-lg"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card page-card">
    <div class="card-body p-3 p-lg-4">
        <div class="table-responsive">
            <table class="table report-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Dia</th>
                        <th>Tema desarrollado</th>
                        <th>Fecha</th>
                        <th>Hora de inicio</th>
                        <th>Firma inicio</th>
                        <th>Hora termino</th>
                        <th>Firma termino</th>
                        <th>Nro. de horas</th>
                        <th>Observaciones</th>
                        <?php if ($isAdmin): ?><th>JustificaciÃ³n</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$clases): ?>
                        <tr><td colspan="<?= $isAdmin ? '10' : '9' ?>" class="text-secondary p-4 text-center">Aun no hay clases registradas.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($clases as $index => $clase): ?>
                        <?php
                            $periodo = date('Y-m', strtotime($clase['fecha']));
                            if ($currentMonth !== null && $currentMonth !== $periodo):
                        ?>
                            <tr class="total-row">
                                <td colspan="6" class="text-end">Total de horas dictadas mes de <?= View::e($nombreMes($currentMonth)) ?></td>
                                <td class="text-center"><?= View::e((string) ($totalesPorMes[$currentMonth] ?? 0)) ?></td>
                                <td></td>
                                <td></td>
                                <?php if ($isAdmin): ?><td></td><?php endif; ?>
                            </tr>
                        <?php endif; ?>
                        <?php $currentMonth = $periodo; ?>
                        <tr>
                            <td class="fw-semibold"><?= View::e($dias[(int) date('N', strtotime($clase['fecha']))] ?? '') ?></td>
                            <td>
                                <div class="fw-semibold"><?= View::e($clase['tema'] ?: $clase['asignatura']) ?></div>
                                <small class="text-secondary"><?= View::e($clase['asignatura']) ?></small>
                            </td>
                            <td class="text-center"><?= View::e(date('d/m/Y', strtotime($clase['fecha']))) ?></td>
                            <td class="text-center"><?= View::e(substr($clase['hora_inicio'], 0, 5)) ?></td>
                            <td class="text-center"><?= View::e($clase['firma'] ?? '') ?></td>
                            <td class="text-center"><?= View::e(substr($clase['hora_termino'], 0, 5)) ?></td>
                            <td class="text-center"><?= View::e($clase['firma_termino'] ?? '') ?></td>
                            <td class="text-center fw-bold"><?= View::e((string) $clase['numero_horas']) ?></td>
                            <td><?= View::e($clase['observaciones'] ?? '') ?></td>
                            <?php if ($isAdmin): ?>
                                <td class="text-center">
                                    <?php if (!empty($clase['justificacion_archivo_path'])): ?>
                                        <a class="btn btn-sm btn-outline-info" href="/admin/justificaciones/<?= View::e((string) $clase['id']) ?>/archivo" target="_blank" rel="noopener">
                                            <i class="bi bi-file-earmark-text me-1"></i> Ver
                                        </a>
                                    <?php elseif (!empty($clase['justificacion_motivo'])): ?>
                                        <span class="badge text-bg-info">Registrada</span>
                                    <?php else: ?>
                                        <span class="text-secondary small">Sin archivo</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>

                        <?php if ($index === array_key_last($clases)): ?>
                            <tr class="total-row">
                                <td colspan="6" class="text-end">Total de horas dictadas mes de <?= View::e($nombreMes($currentMonth)) ?></td>
                                <td class="text-center"><?= View::e((string) ($totalesPorMes[$currentMonth] ?? 0)) ?></td>
                                <td></td>
                                <td></td>
                                <?php if ($isAdmin): ?><td></td><?php endif; ?>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
