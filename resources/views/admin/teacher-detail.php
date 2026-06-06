<?php

use App\Core\View;

$title = 'Detalle: ' . View::e($docente['apellidos'] . ', ' . $docente['nombres']);

$dias = [
    1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
    5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
];

$mesesNombres = [
    '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
    '05' => 'Mayo',  '06' => 'Junio',   '07' => 'Julio',  '08' => 'Agosto',
    '09' => 'Setiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre',
];

$currentMonth = null;
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <span class="section-title">Administración / Docentes</span>
        <h1 class="h3 fw-bold mb-1">
            <i class="bi bi-person-lines-fill me-1"></i>
            <?= View::e($docente['apellidos'] . ', ' . $docente['nombres']) ?>
        </h1>
        <p class="text-secondary mb-0">Detalle completo de clases dictadas y horas trabajadas.</p>
    </div>
    <div class="d-flex flex-column flex-sm-row gap-2 align-items-end">
        <form class="d-flex gap-2 align-items-end" method="GET" action="/admin/docentes/<?= $docente['id'] ?>">
            <div>
                <label class="form-label small fw-semibold mb-1 visually-hidden" for="filterMes">Filtrar por mes</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-funnel"></i></span>
                    <select class="form-select" name="mes" id="filterMes" onchange="this.form.submit()">
                        <option value="">Todos los meses</option>
                        <?php foreach ($allMeses as $mes): ?>
                            <option value="<?= View::e($mes) ?>" <?= ($selectedMonth ?? '') === $mes ? 'selected' : '' ?>>
                                <?php
                                    $parts = explode('-', $mes);
                                    echo ($mesesNombres[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
                                ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($selectedMonth): ?>
                        <a class="btn btn-outline-secondary" href="/admin/docentes/<?= $docente['id'] ?>">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
        <a href="/admin/docentes/<?= $docente['id'] ?>/excel<?= $selectedMonth ? '?mes=' . View::e($selectedMonth) : '' ?>" class="btn btn-success fw-bold">
            <i class="bi bi-file-earmark-excel me-1"></i> Exportar Excel
        </a>
        <a href="/admin/reportes/horas-docentes" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Volver al Reporte
        </a>
    </div>
</div>

<!-- Info del Docente + KPIs -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card page-card h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person-badge me-2" style="color:var(--cpu-blue)"></i>Información del Docente
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-secondary" style="width:130px;">Nombres</td>
                        <td class="fw-semibold"><?= View::e($docente['nombres']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary">Apellidos</td>
                        <td class="fw-semibold"><?= View::e($docente['apellidos']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary">DNI</td>
                        <td class="fw-semibold"><?= View::e($docente['dni']) ?></td>
                    </tr>
                    <?php if (!empty($docente['especialidad'])): ?>
                        <tr>
                            <td class="text-secondary">Especialidad</td>
                            <td><?= View::e($docente['especialidad']) ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($docente['correo'])): ?>
                        <tr>
                            <td class="text-secondary">Correo</td>
                            <td><?= View::e($docente['correo']) ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($docente['telefono'])): ?>
                        <tr>
                            <td class="text-secondary">Teléfono</td>
                            <td><?= View::e($docente['telefono']) ?></td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="row g-3 h-100">
            <div class="col-6">
                <div class="card page-card h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <div class="h2 fw-bold mb-1" style="color:var(--cpu-blue)"><?= $totalHoras ?></div>
                        <div class="text-secondary small">Horas Totales</div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card page-card h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <div class="h2 fw-bold mb-1" style="color:var(--cpu-navy)"><?= $totalClases ?></div>
                        <div class="text-secondary small">Clases Dictadas</div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card page-card h-100">
                    <div class="card-header bg-white border-bottom-0 pt-3 px-4">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-calendar2-range me-1" style="color:var(--cpu-blue)"></i>Horas por Mes
                        </h6>
                    </div>
                    <div class="card-body px-4 pb-3 pt-0">
                        <?php if (empty($horasPorMes)): ?>
                            <p class="text-muted mb-0 text-center">Sin datos</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Período</th>
                                            <th class="text-center">Horas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($horasPorMes as $periodo): ?>
                                            <?php
                                                list($y, $m) = explode('-', $periodo['periodo']);
                                                $mesNombre = ($mesesNombres[$m] ?? $m) . ' ' . $y;
                                            ?>
                                            <tr>
                                                <td><?= View::e($mesNombre) ?></td>
                                                <td class="text-center">
                                                    <span class="badge text-bg-info fw-bold"><?= $periodo['total'] ?></span>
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
        </div>
    </div>
</div>

<!-- Tabla de Clases -->
<div class="card page-card">
    <div class="card-header bg-white border-bottom-0 pt-4 px-4">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-journal-text me-2" style="color:var(--cpu-blue)"></i>Clases Dictadas
        </h5>
    </div>
    <div class="card-body p-3 p-lg-4">
        <?php if (empty($clases)): ?>
            <div class="text-center py-4">
                <i class="bi bi-inbox display-5 text-secondary d-block mb-2"></i>
                <p class="text-secondary">Este docente no tiene clases registradas.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table report-table align-middle mb-0">
                    <thead>
                        <tr>
                        <th>Día</th>
                        <th>Asignatura</th>
                        <th>Tema</th>
                        <th>Fecha</th>
                        <th>Hora Inicio</th>
                        <th>Firma inicio</th>
                        <th>Hora Término</th>
                        <th>Firma término</th>
                        <th>Aula</th>
                        <th>Nro. Horas</th>
                        <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clases as $index => $clase): ?>
                            <?php
                                $periodo = date('Y-m', strtotime($clase['fecha']));
                                if ($currentMonth !== null && $currentMonth !== $periodo):
                            ?>
                                <tr style="background:#f0f7ff;">
                                    <td colspan="9" class="text-end fw-bold text-uppercase" style="color:var(--cpu-navy);">
                                        Total horas <?= View::e($mesesNombres[substr($currentMonth, 5, 2)] ?? $currentMonth) ?>
                                    </td>
                                    <td class="text-center fw-bold" style="background:rgba(18,217,239,.15);">
                                        <?php
                                            $horasMes = 0;
                                            foreach ($clases as $c) {
                                                if (date('Y-m', strtotime($c['fecha'])) === $currentMonth) {
                                                    $horasMes += $c['numero_horas'];
                                                }
                                            }
                                            echo $horasMes;
                                        ?>
                                    </td>
                                    <td colspan="1"></td>
                                </tr>
                            <?php endif; ?>
                            <?php $currentMonth = $periodo; ?>
                            <tr>
                                <td class="fw-semibold"><?= View::e($dias[(int) date('N', strtotime($clase['fecha']))] ?? '') ?></td>
                                <td><?= View::e($clase['asignatura']) ?></td>
                                <td><?= View::e($clase['tema'] ?? '') ?></td>
                                <td class="text-center"><?= View::e(date('d/m/Y', strtotime($clase['fecha']))) ?></td>
                                <td class="text-center"><?= View::e(substr($clase['hora_inicio'], 0, 5)) ?></td>
                                <td class="text-center"><?= View::e($clase['firma'] ?? '') ?></td>
                                <td class="text-center"><?= View::e(substr($clase['hora_termino'], 0, 5)) ?></td>
                                <td class="text-center"><?= View::e($clase['firma_termino'] ?? '') ?></td>
                                <td class="text-center"><?= View::e($clase['aula']) ?></td>
                                <td class="text-center fw-bold"><?= View::e((string) $clase['numero_horas']) ?></td>
                                <td><?= View::e($clase['observaciones'] ?? '') ?></td>
                            </tr>

                            <?php if ($index === array_key_last($clases)): ?>
                                <tr style="background:#f0f7ff;">
                                    <td colspan="9" class="text-end fw-bold text-uppercase" style="color:var(--cpu-navy);">
                                        Total horas <?= View::e($mesesNombres[substr($currentMonth, 5, 2)] ?? $currentMonth) ?>
                                    </td>
                                    <td class="text-center fw-bold" style="background:rgba(18,217,239,.15);">
                                        <?php
                                            $horasMes = 0;
                                            foreach ($clases as $c) {
                                                if (date('Y-m', strtotime($c['fecha'])) === $currentMonth) {
                                                    $horasMes += $c['numero_horas'];
                                                }
                                            }
                                            echo $horasMes;
                                        ?>
                                    </td>
                                    <td colspan="1"></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:var(--cpu-navy);color:#fff;">
                            <td colspan="9" class="text-end fw-bold text-uppercase">TOTAL GENERAL</td>
                            <td class="text-center fw-bold fs-5"><?= $totalHoras ?></td>
                            <td colspan="1"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
