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

$subtitulo = isset($exportPeriod) && $exportPeriod
    ? 'REGISTRO DE CLASES DICTADAS - ' . $nombreMes($exportPeriod) . ' ' . substr($exportPeriod, 0, 4)
    : 'REGISTRO DE CLASES DICTADAS';

$currentMonth = null;

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
        }

        .title {
            background: #211b78;
            color: #ffffff;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }

        .subtitle {
            background: #12d9ef;
            color: #061627;
            font-weight: bold;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th {
            background: #eef6ff;
            color: #111827;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }

        th,
        td {
            border: 1px solid #1f2937;
            padding: 8px;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .fw-bold {
            font-weight: bold;
        }

        .total-row td {
            background: #f8fafc;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td class="title" colspan="9">CENTRO PREUNIVERSITARIO</td>
        </tr>
        <tr>
            <td class="subtitle" colspan="9"><?= View::e($subtitulo) ?></td>
        </tr>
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
        </tr>

        <?php if (!$clases): ?>
            <tr>
                <td colspan="9" class="text-center">Aun no hay clases registradas.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($clases as $index => $clase): ?>
            <?php
                $periodo = date('Y-m', strtotime($clase['fecha']));
                if ($currentMonth !== null && $currentMonth !== $periodo):
            ?>
                <tr class="total-row">
                    <td colspan="6">Total de horas dictadas mes de <?= View::e($nombreMes($currentMonth)) ?></td>
                    <td class="text-center"><?= View::e((string) ($totalesPorMes[$currentMonth] ?? 0)) ?></td>
                    <td></td>
                    <td></td>
                </tr>
            <?php endif; ?>
            <?php $currentMonth = $periodo; ?>
            <tr>
                <td class="fw-bold"><?= View::e($dias[(int) date('N', strtotime($clase['fecha']))] ?? '') ?></td>
                <td>
                    <span class="fw-bold"><?= View::e($clase['tema'] ?: $clase['asignatura']) ?></span><br>
                    <?= View::e($clase['asignatura']) ?>
                </td>
                <td class="text-center"><?= View::e(date('d/m/Y', strtotime($clase['fecha']))) ?></td>
                <td class="text-center"><?= View::e(substr($clase['hora_inicio'], 0, 5)) ?></td>
                <td class="text-center"><?= View::e($clase['firma'] ?? '') ?></td>
                <td class="text-center"><?= View::e(substr($clase['hora_termino'], 0, 5)) ?></td>
                <td class="text-center"><?= View::e($clase['firma_termino'] ?? '') ?></td>
                <td class="text-center fw-bold"><?= View::e((string) $clase['numero_horas']) ?></td>
                <td><?= View::e($clase['observaciones'] ?? '') ?></td>
            </tr>

            <?php if ($index === array_key_last($clases)): ?>
                <tr class="total-row">
                    <td colspan="6">Total de horas dictadas mes de <?= View::e($nombreMes($currentMonth)) ?></td>
                    <td class="text-center"><?= View::e((string) ($totalesPorMes[$currentMonth] ?? 0)) ?></td>
                    <td></td>
                    <td></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>
