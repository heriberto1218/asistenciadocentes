<?php

use App\Core\View;

$title = 'Panel de Administración';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 style="color: #211b78;">
                <i class="bi bi-speedometer2"></i> Panel de Administración
            </h1>
            <p class="text-muted">Bienvenido, <?= View::e($_SESSION['user']['email']); ?></p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h2 style="color: #045fd6;" class="mb-2"><?= $totalDocentes; ?></h2>
                    <p class="text-muted mb-0">
                        <i class="bi bi-people"></i> Docentes Registrados
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h2 style="color: #045fd6;" class="mb-2"><?= $totalClases; ?></h2>
                    <p class="text-muted mb-0">
                        <i class="bi bi-book"></i> Clases Registradas
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h2 style="color: #045fd6;" class="mb-2"><?= number_format($totalHoras, 0); ?></h2>
                    <p class="text-muted mb-0">
                        <i class="bi bi-clock"></i> Horas Totales
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: #211b78; color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart"></i> Reportes
                    </h5>
                </div>
                <div class="card-body">
                    <a href="/admin/reportes/horas-docentes" class="btn btn-primary mb-2 w-100">
                        <i class="bi bi-file-earmark-pdf"></i> Horas por Docente
                    </a>
                    <a href="/clases/exportar-excel" class="btn btn-success w-100">
                        <i class="bi bi-file-earmark-excel"></i> Exportar a Excel
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: #211b78; color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-gear"></i> Accesos Rápidos
                    </h5>
                </div>
                <div class="card-body">
                    <a href="/docentes" class="btn btn-outline-primary mb-2 w-100">
                        <i class="bi bi-person-badge"></i> Gestionar Docentes
                    </a>
                    <a href="/clases" class="btn btn-outline-primary w-100">
                        <i class="bi bi-journal-text"></i> Ver Clases
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
