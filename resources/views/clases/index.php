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
            <a class="btn btn-info fw-bold" href="/clases/exportar-excel">
                <i class="bi bi-file-earmark-excel me-1"></i> Exportar Excel
            </a>
        <?php endif; ?>
        <a class="btn btn-primary" href="/clases/crear">
            <i class="bi bi-plus-circle me-1"></i> Registrar clase
        </a>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-success shadow-sm"><i class="bi bi-check-circle me-1"></i><?= View::e($flash) ?></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat p-3 shadow-sm">
            <div class="text-secondary small">Total general de horas</div>
            <div class="h3 mb-0 fw-bold"><?= View::e((string) $totalHoras) ?></div>
        </div>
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
                        <th>Hora termino</th>
                        <th>Nro. de horas</th>
                        <th>Firma</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$clases): ?>
                        <tr><td colspan="8" class="text-secondary p-4 text-center">Aun no hay clases registradas.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($clases as $index => $clase): ?>
                        <?php
                            $periodo = date('Y-m', strtotime($clase['fecha']));
                            if ($currentMonth !== null && $currentMonth !== $periodo):
                        ?>
                            <tr class="total-row">
                                <td colspan="5" class="text-end">Total de horas dictadas mes de <?= View::e($nombreMes($currentMonth)) ?></td>
                                <td class="text-center"><?= View::e((string) ($totalesPorMes[$currentMonth] ?? 0)) ?></td>
                                <td></td>
                                <td></td>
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
                            <td class="text-center"><?= View::e(substr($clase['hora_termino'], 0, 5)) ?></td>
                            <td class="text-center fw-bold"><?= View::e((string) $clase['numero_horas']) ?></td>
                            <td class="text-center"><?= View::e($clase['firma'] ?? '') ?></td>
                            <td><?= View::e($clase['observaciones'] ?? '') ?></td>
                        </tr>

                        <?php if ($index === array_key_last($clases)): ?>
                            <tr class="total-row">
                                <td colspan="5" class="text-end">Total de horas dictadas mes de <?= View::e($nombreMes($currentMonth)) ?></td>
                                <td class="text-center"><?= View::e((string) ($totalesPorMes[$currentMonth] ?? 0)) ?></td>
                                <td></td>
                                <td></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
