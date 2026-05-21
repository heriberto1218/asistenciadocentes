<?php

use App\Core\View;

$monthNames = [
    '01' => 'ENE', '02' => 'FEB', '03' => 'MAR', '04' => 'ABR',
    '05' => 'MAY', '06' => 'JUN', '07' => 'JUL', '08' => 'AGO',
    '09' => 'SEP', '10' => 'OCT', '11' => 'NOV', '12' => 'DIC',
];

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; }
        .title { background: #211b78; color: #ffffff; font-size: 18px; font-weight: bold; text-align: center; }
        .subtitle { background: #12d9ef; color: #061627; font-weight: bold; text-align: center; font-size: 14px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #eef6ff; color: #111827; font-weight: bold; text-transform: uppercase; text-align: center; font-size: 11px; }
        th, td { border: 1px solid #1f2937; padding: 6px 8px; vertical-align: middle; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .total-row td { background: #f8fafc; font-weight: bold; }
        .grand-total td { background: #211b78; color: #ffffff; font-weight: bold; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td class="title" colspan="<?= count($meses) + 2 ?>">CENTRO PREUNIVERSITARIO - REPORTE DE HORAS POR DOCENTE</td>
        </tr>
        <tr>
            <td class="subtitle" colspan="<?= count($meses) + 2 ?>">Generado: <?= date('d/m/Y H:i') ?></td>
        </tr>
        <tr>
            <th style="min-width:200px;">Docente</th>
            <?php foreach ($meses as $mes): ?>
                <th>
                    <?php
                        list($year, $month) = explode('-', $mes);
                        echo $monthNames[$month] . ' ' . substr($year, -2);
                    ?>
                </th>
            <?php endforeach; ?>
            <th style="background:#045fd6;color:#fff;">TOTAL</th>
        </tr>

        <?php foreach ($docentes as $docenteKey => $docente): ?>
            <tr>
                <td class="fw-bold"><?= View::e($docenteKey) ?></td>
                <?php foreach ($meses as $mes): ?>
                    <td class="text-center">
                        <?php
                            $horas = $docente['horas'][$mes] ?? 0;
                            echo $horas > 0 ? $horas : '-';
                        ?>
                    </td>
                <?php endforeach; ?>
                <td class="text-center fw-bold" style="background:#e0f7fa;"><?= $docente['total'] ?></td>
            </tr>
        <?php endforeach; ?>

        <tr class="total-row">
            <td class="fw-bold" style="text-align:right;">TOTALES</td>
            <?php foreach ($meses as $mes): ?>
                <td class="text-center fw-bold">
                    <?php
                        $totalMes = 0;
                        foreach ($docentes as $d) {
                            $totalMes += $d['horas'][$mes] ?? 0;
                        }
                        echo $totalMes > 0 ? $totalMes : '-';
                    ?>
                </td>
            <?php endforeach; ?>
            <td class="text-center fw-bold" style="background:#12d9ef;">
                <?= array_sum(array_map(function($d) { return $d['total']; }, $docentes)) ?>
            </td>
        </tr>
    </table>
</body>
</html>
