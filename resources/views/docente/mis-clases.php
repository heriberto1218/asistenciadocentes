<?php

use App\Core\View;

$title = 'Mis Clases';

$dias = [
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miercoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sabado',
    7 => 'Domingo',
];

$diaDesdeFecha = static function (?string $fecha) use ($dias): string {
    if (!$fecha) {
        return '';
    }
    $timestamp = strtotime($fecha);
    return $timestamp ? ($dias[(int) date('N', $timestamp)] ?? '') : '';
};
?>
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="section-title">Panel Docente</span>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-journal-text me-1"></i> Mis Clases
            </h1>
            <p class="text-secondary mb-0">Historial completo de clases registradas</p>
        </div>
        <div class="d-flex gap-2">
            <a href="/docente/dashboard" class="btn btn-outline-secondary">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Filtro por período -->
<div class="card page-card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="/docente/mis-clases" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small mb-1">Filtrar por mes:</label>
                <select name="periodo" class="form-select" style="min-height:40px;">
                    <option value="">Todos los meses</option>
                    <?php foreach ($mesesDisponibles as $m): ?>
                        <option value="<?= View::e($m['periodo']) ?>" <?= $periodo === $m['periodo'] ? 'selected' : '' ?>>
                            <?php
                                $parts = explode('-', $m['periodo']);
                                $mesesNombres = ['01'=>'Enero','02'=>'Febrero','03'=>'Marzo','04'=>'Abril','05'=>'Mayo','06'=>'Junio','07'=>'Julio','08'=>'Agosto','09'=>'Setiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre'];
                                echo ($mesesNombres[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
                            ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary" style="min-height:40px;">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
            </div>
            <?php if ($periodo): ?>
                <div class="col-auto">
                    <a href="/docente/mis-clases" class="btn btn-outline-secondary" style="min-height:40px;">
                        <i class="bi bi-x me-1"></i> Limpiar filtro
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card page-card border-0 shadow-sm">
    <div class="card-header bg-white pt-4 px-4 border-bottom-0 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h5 fw-bold mb-1">Registros guardados</h2>
            <p class="text-secondary mb-0">Tus clases registradas.</p>
        </div>
        <span class="badge fs-6 px-3 py-1" style="background:#059669;">
            Total: <?= $totalHorasPeriodo ?>h
        </span>
    </div>
    <div class="card-body p-3 p-lg-4">
        <?php if (empty($clases)): ?>
            <p class="text-secondary text-center py-4">
                <i class="bi bi-info-circle me-1"></i>
                <?= $periodo ? 'No hay clases registradas en este período.' : 'No tienes clases registradas aún.' ?>
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table report-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Dia</th>
                            <th>Docente</th>
                            <th>Tema desarrollado</th>
                            <th>Fecha</th>
                            <th>Hora de inicio</th>
                            <th>Firma inicio</th>
                            <th>Hora termino</th>
                            <th>Firma termino</th>
                            <th>Nro. de horas</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clases as $registro): ?>
                            <tr>
                                <td class="fw-semibold"><?= View::e($diaDesdeFecha($registro['fecha'] ?? null)) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= View::e($registro['docente_nombre'] ?? '') ?></div>
                                    <small class="text-secondary"><?= View::e($registro['asignatura'] ?? '') ?><?= ($registro['aula'] ?? '') ? ' / Aula ' . View::e($registro['aula']) : '' ?></small>
                                </td>
                                <td><?= View::e($registro['tema'] ?: $registro['asignatura']) ?></td>
                                <td class="text-center"><?= View::e(date('d/m/Y', strtotime($registro['fecha']))) ?></td>
                                <td class="text-center"><?= View::e(substr((string) $registro['hora_inicio'], 0, 5)) ?></td>
                                <td class="text-center"><?= View::e($registro['firma'] ?? '') ?></td>
                                <td class="text-center"><?= View::e(substr((string) $registro['hora_termino'], 0, 5)) ?></td>
                                <td class="text-center"><?= View::e($registro['firma_termino'] ?? '') ?></td>
                                <td class="text-center fw-bold"><?= View::e((string) $registro['numero_horas']) ?></td>
                                <td><?= View::e($registro['observaciones'] ?? '') ?></td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="/docente/clases/<?= View::e((string) $registro['id']) ?>/editar">
                                            <i class="bi bi-pencil-square me-1"></i> Editar
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger btn-eliminar-clase"
                                                type="button"
                                                data-id="<?= View::e((string) $registro['id']) ?>"
                                                data-docente="<?= View::e($registro['docente_nombre'] ?? '') ?>"
                                                data-fecha="<?= View::e(date('d/m/Y', strtotime($registro['fecha']))) ?>"
                                                data-horas="<?= View::e((string) $registro['numero_horas']) ?>">
                                            <i class="bi bi-trash me-1"></i> Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function(char) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char];
        });
    }

    document.querySelectorAll('.btn-eliminar-clase').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const docente = this.dataset.docente;
            const fecha = this.dataset.fecha;
            const horas = this.dataset.horas;

            Swal.fire({
                title: '¿Confirmar eliminación?',
                html: `<p class="mb-3">¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.</p>
                       <div class="p-3 rounded text-start" style="background: #f9fafb; border: 1px solid #e5e7eb; font-size: 0.9rem; color: #374151;">
                           <strong>Docente:</strong> ${escapeHtml(docente)}<br>
                           <strong>Fecha:</strong> ${escapeHtml(fecha)}<br>
                           <strong>Horas:</strong> ${escapeHtml(horas)} hora(s)
                       </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'post';
                    form.action = '/docente/clases/' + id;

                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';

                    form.appendChild(methodInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});
</script>
