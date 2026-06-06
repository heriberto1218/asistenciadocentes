<?php

use App\Core\View;

$dias = [
    1 => 'Lunes', 2 => 'Martes', 3 => 'Miercoles', 4 => 'Jueves',
    5 => 'Viernes', 6 => 'Sabado', 7 => 'Domingo',
];

$meses = [
    '01' => 'ENERO', '02' => 'FEBRERO', '03' => 'MARZO', '04' => 'ABRIL',
    '05' => 'MAYO',  '06' => 'JUNIO',   '07' => 'JULIO',  '08' => 'AGOSTO',
    '09' => 'SETIEMBRE', '10' => 'OCTUBRE', '11' => 'NOVIEMBRE', '12' => 'DICIEMBRE',
];

$currentMonth = null;

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; }
        .title { background: #211b78; color: #ffffff; font-size: 18px; font-weight: bold; text-align: center; }
        .subtitle { background: #12d9ef; color: #061627; font-weight: bold; text-align: center; font-size: 14px; }
        .info { background: #f0f7ff; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #eef6ff; color: #111827; font-weight: bold; text-transform: uppercase; text-align: center; font-size: 11px; }
        th, td { border: 1px solid #1f2937; padding: 6px 8px; vertical-align: middle; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .total-row td { background: #f8fafc; font-weight: bold; text-transform: uppercase; }
        .grand-total td { background: #211b78; color: #ffffff; font-weight: bold; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td class="title" colspan="10">CENTRO PREUNIVERSITARIO - DETALLE DE DOCENTE</td>
        </tr>
        <tr>
            <td class="subtitle" colspan="10"><?= View::e($docente['apellidos'] . ', ' . $docente['nombres']) ?></td>
        </tr>
        <tr>
            <td class="info" colspan="2"><strong>DNI:</strong> <?= View::e($docente['dni']) ?></td>
            <td class="info" colspan="3"><strong>Especialidad:</strong> <?= View::e($docente['especialidad'] ?? 'N/A') ?></td>
            <td class="info" colspan="2"><strong>Total Horas:</strong> <?= $totalHoras ?></td>
            <td class="info" colspan="3"><strong>Generado:</strong> <?= date('d/m/Y H:i') ?></td>
        </tr>
        <tr>
            <th>Dia</th>
            <th>Asignatura</th>
            <th>Tema</th>
            <th>Fecha</th>
            <th>Hora de inicio</th>
            <th>Firma inicio</th>
            <th>Hora termino</th>
            <th>Firma termino</th>
            <th>Aula</th>
            <th>Nro. de horas</th>
            <th>Observaciones</th>
        </tr>

        <?php if (empty($clases)): ?>
            <tr>
                <td colspan="11" class="text-center">No hay clases registradas para este docente.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($clases as $index => $clase): ?>
            <?php
                $periodo = date('Y-m', strtotime($clase['fecha']));
                if ($currentMonth !== null && $currentMonth !== $periodo):
            ?>
                <tr class="total-row">
                    <td colspan="9" style="text-align:right;">Total horas mes de <?= View::e($meses[substr($currentMonth, 5, 2)] ?? $currentMonth) ?></td>
                    <td class="text-center">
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
                <td class="fw-bold"><?= View::e($dias[(int) date('N', strtotime($clase['fecha']))] ?? '') ?></td>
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
                <tr class="total-row">
                    <td colspan="9" style="text-align:right;">Total horas mes de <?= View::e($meses[substr($currentMonth, 5, 2)] ?? $currentMonth) ?></td>
                    <td class="text-center">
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

        <tr class="grand-total">
            <td colspan="9" style="text-align:right;">TOTAL GENERAL</td>
            <td class="text-center" style="font-size:14px;"><?= $totalHoras ?></td>
            <td colspan="1"></td>
        </tr>
    </table>
</body>
</html>
