<?php

use App\Core\View;
use App\Http\Middleware\AuthMiddleware;

$isAdmin = AuthMiddleware::isAdmin();
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <span class="section-title">Justificaciones</span>
        <h1 class="h3 fw-bold mb-1"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Justificaciones registradas</h1>
        <p class="text-secondary mb-0">Total: <strong><?= $total ?></strong> justificacion(es).</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-success" href="/justificaciones/exportar-excel">
            <i class="bi bi-file-earmark-excel me-1"></i> Descargar Excel
        </a>
        <a class="btn btn-primary" href="/justificaciones/crear">
            <i class="bi bi-plus-circle me-1"></i> Nueva justificacion
        </a>
    </div>
</div>

<div class="card page-card">
    <div class="card-body p-3 p-lg-4">
        <div class="table-responsive">
            <table class="table report-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Docente</th>
                        <th>DNI</th>
                        <th>Nombres y apellidos</th>
                        <th>Telefono</th>
                        <th>Tipo</th>
                        <th>Clase a dictar</th>
                        <th>Aula</th>
                        <th>Fecha</th>
                        <th>Motivo</th>
                        <th>Archivo</th>
                        <th>Registrado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$justificaciones): ?>
                        <tr><td colspan="12" class="text-secondary text-center p-4">No hay justificaciones registradas.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($justificaciones as $j): ?>
                        <tr>
                            <td><?= (int) $j['id'] ?></td>
                            <td><?= View::e($j['docente_nombre'] ?? '-') ?></td>
                            <td><?= View::e($j['dni'] ?? '') ?></td>
                            <td><?= View::e($j['apellidos'] ?? '') ?>, <?= View::e($j['nombres'] ?? '') ?></td>
                            <td><?= View::e($j['telefono'] ?? '') ?></td>
                            <td>
                                <?php if (($j['tipo'] ?? '') === 'asistencia'): ?>
                                    <span class="badge text-bg-success">Asistencia</span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning text-dark">Permiso</span>
                                <?php endif; ?>
                            </td>
                            <td><?= View::e($j['clase_a_dictar'] ?? '') ?></td>
                            <td><?= View::e($j['aula'] ?? '') ?></td>
                            <td><?= date('d/m/Y', strtotime($j['fecha_justificacion'])) ?></td>
                            <td><?= View::e($j['motivo'] ?? '') ?></td>
                            <td class="text-center">
                                <?php if (!empty($j['archivo_path'])): ?>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a class="btn btn-sm btn-outline-info" href="/justificaciones/<?= (int) $j['id'] ?>/archivo" target="_blank" rel="noopener" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a class="btn btn-sm btn-outline-success" href="/justificaciones/<?= (int) $j['id'] ?>/archivo?download=1" title="Descargar">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span class="text-secondary small">Sin archivo</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:.8rem;"><?= date('d/m/Y H:i', strtotime($j['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
