<?php

use App\Core\View;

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
$mes = $meses[date('m', strtotime($asistencia['fecha']))] ?? '';

?>
<div class="print-actions">
    <div class="actions">
        <a class="button secondary" href="/asistencias">Volver</a>
        <a class="button warning" href="/asistencias/<?= View::e((string) $asistencia['id']) ?>/editar">Editar</a>
    </div>
    <button onclick="window.print()">Imprimir formato</button>
</div>

<section class="report">
    <header class="report-header">
        <div class="seal">UN</div>
        <div>
            <h2>Universidad Nacional Micaela Bastidas de Apurimac<br>Centro Preuniversitario</h2>
            <div class="report-subtitle">"Año de la recuperacion y consolidacion de la economia peruana"</div>
        </div>
        <div class="seal">CE</div>
    </header>

    <div class="report-title">Control de asistencia ciclo regular</div>

    <div class="meta-grid">
        <div class="meta-box">DOCENTE: <?= View::e($asistencia['docente']) ?></div>
        <div class="meta-box">ASIGNATURA: <?= View::e($asistencia['asignatura']) ?></div>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th>Dia</th>
                <th>Tema desarrollado</th>
                <th>Fecha</th>
                <th>Hora de inicio</th>
                <th>Firma</th>
                <th>Aula</th>
                <th>Hora de termino</th>
                <th>Firma</th>
                <th>Nro. de horas</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= View::e($asistencia['dia']) ?></td>
                <td class="left"><?= View::e($asistencia['tema']) ?></td>
                <td><?= View::e(date('d/m/Y', strtotime($asistencia['fecha']))) ?></td>
                <td><?= View::e($asistencia['hora_inicio']) ?></td>
                <td><?= View::e($asistencia['firma_inicio']) ?></td>
                <td><?= View::e($asistencia['aula']) ?></td>
                <td><?= View::e($asistencia['hora_fin']) ?></td>
                <td><?= View::e($asistencia['firma_fin']) ?></td>
                <td><?= View::e((string) $asistencia['numero_horas']) ?></td>
                <td><?= View::e($asistencia['observaciones']) ?></td>
            </tr>
            <tr class="total-row">
                <td colspan="8">TOTAL DE HORAS DICTADAS MES DE <?= View::e($mes) ?></td>
                <td colspan="2"><?= View::e((string) $totalMes) ?></td>
            </tr>
        </tbody>
    </table>
</section>
