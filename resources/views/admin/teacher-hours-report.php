<?php

use App\Core\View;

$title = 'Reporte de Horas por Docente';
?>

<div class="container-fluid my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 style="color: #211b78;" class="mb-1">
                <i class="bi bi-bar-chart"></i> Horas Trabajadas por Docente y Mes
            </h1>
            <p class="text-muted">Desglose detallado de horas por docente</p>
        </div>
    </div>

    <?php if (empty($docentes)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> No hay datos de clases registrados aún.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead style="background-color: #211b78; color: white;">
                    <tr>
                        <th>Docente</th>
                        <?php foreach ($meses as $mes): ?>
                            <th class="text-center">
                                <?php
                                    list($year, $month) = explode('-', $mes);
                                    $monthName = [
                                        '01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr',
                                        '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
                                        '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic'
                                    ];
                                    echo $monthName[$month] . ' ' . substr($year, -2);
                                ?>
                            </th>
                        <?php endforeach; ?>
                        <th class="text-center" style="background-color: #045fd6; color: white;">
                            <strong>Total</strong>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($docentes as $docenteKey => $docente): ?>
                        <tr>
                            <td>
                                <strong><?= View::e($docente['apellidos'] . ', ' . $docente['nombres']); ?></strong>
                            </td>
                            <?php foreach ($meses as $mes): ?>
                                <td class="text-center">
                                    <?php
                                        $horas = $docente['horas'][$mes] ?? 0;
                                        echo $horas > 0 ? $horas : '-';
                                    ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="text-center" style="background-color: #12d9ef;">
                                <strong><?= $docente['total']; ?></strong>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color: #045fd6; color: white;">
                        <h5 class="mb-0">Resumen General</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Total de Docentes:</strong> <?= count($docentes); ?></p>
                        <p><strong>Períodos Registrados:</strong> <?= count($meses); ?></p>
                        <?php
                            $horasTotal = array_sum(array_map(function($d) { return $d['total']; }, $docentes));
                        ?>
                        <p><strong>Horas Totales:</strong> <?= $horasTotal; ?> horas</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3 mb-4">
            <div class="col-md-12">
                <a href="/admin/dashboard" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al Dashboard
                </a>
                <a href="/clases/exportar-excel" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i> Exportar a Excel
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
