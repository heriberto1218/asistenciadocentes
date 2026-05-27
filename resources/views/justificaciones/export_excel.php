<?php

use App\Core\View;

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; }
        .title { background: #211b78; color: #ffffff; font-size: 20px; font-weight: bold; text-align: center; }
        .subtitle { background: #12d9ef; color: #061627; font-weight: bold; text-align: center; font-size: 14px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #eef6ff; color: #111827; font-weight: bold; text-transform: uppercase; text-align: center; font-size: 11px; }
        th, td { border: 1px solid #1f2937; padding: 6px 8px; vertical-align: middle; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .permiso { background: #fff3cd; }
        .asistencia { background: #d1e7dd; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td class="title" colspan="11">CENTRO PREUNIVERSITARIO - JUSTIFICACIONES REGISTRADAS</td>
        </tr>
        <tr>
            <td class="subtitle" colspan="11">Generado: <?= date('d/m/Y H:i') ?></td>
        </tr>
        <tr>
            <th>#</th>
            <th>Docente</th>
            <th>DNI</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Telefono</th>
            <th>Tipo</th>
            <th>Clase a dictar</th>
            <th>Aula</th>
            <th>Fecha</th>
            <th>Motivo</th>
        </tr>

        <?php if (!$justificaciones): ?>
            <tr>
                <td colspan="11" class="text-center">No hay justificaciones registradas.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($justificaciones as $j): ?>
            <tr class="<?= ($j['tipo'] ?? 'permiso') === 'asistencia' ? 'asistencia' : 'permiso' ?>">
                <td class="text-center"><?= (int) $j['id'] ?></td>
                <td><?= View::e($j['docente_nombre'] ?? '-') ?></td>
                <td><?= View::e($j['dni'] ?? '') ?></td>
                <td><?= View::e($j['nombres'] ?? '') ?></td>
                <td><?= View::e($j['apellidos'] ?? '') ?></td>
                <td><?= View::e($j['telefono'] ?? '') ?></td>
                <td class="text-center fw-bold"><?= ($j['tipo'] ?? 'permiso') === 'asistencia' ? 'ASISTENCIA' : 'PERMISO' ?></td>
                <td><?= View::e($j['clase_a_dictar'] ?? '') ?></td>
                <td class="text-center"><?= View::e($j['aula'] ?? '') ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($j['fecha_justificacion'])) ?></td>
                <td><?= View::e($j['motivo'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if ($justificaciones): ?>
            <tr>
                <td colspan="11" style="background:#f8fafc;font-weight:bold;text-align:right;">
                    Total: <?= count($justificaciones) ?> justificacion(es)
                </td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
