<?php

use App\Core\View;

?>
<div class="page-head">
    <div>
        <h1>Control de asistencia</h1>
        <p class="muted">Gestiona los registros de clases dictadas y el total de horas.</p>
    </div>
    <a class="button" href="/asistencias/crear">Nuevo registro</a>
</div>

<?php if ($flash): ?>
    <div class="alert"><?= View::e($flash) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="toolbar">
        <form class="search" method="get" action="/asistencias">
            <input name="buscar" value="<?= View::e($search) ?>" placeholder="Buscar por docente, asignatura, tema o fecha">
            <button type="submit">Buscar</button>
            <?php if ($search !== ''): ?>
                <a class="button secondary" href="/asistencias">Limpiar</a>
            <?php endif; ?>
        </form>
        <strong>Total de horas: <?= View::e((string) $totalHoras) ?></strong>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Docente</th>
                    <th>Asignatura</th>
                    <th>Tema</th>
                    <th>Horario</th>
                    <th>Horas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$asistencias): ?>
                    <tr>
                        <td colspan="7" class="muted">Aun no hay registros de asistencia.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($asistencias as $asistencia): ?>
                    <tr>
                        <td><?= View::e($asistencia['fecha']) ?><br><span class="muted"><?= View::e($asistencia['dia']) ?></span></td>
                        <td><?= View::e($asistencia['docente']) ?></td>
                        <td><?= View::e($asistencia['asignatura']) ?></td>
                        <td><?= View::e($asistencia['tema']) ?></td>
                        <td><?= View::e($asistencia['hora_inicio']) ?> - <?= View::e($asistencia['hora_fin']) ?><br><span class="muted">Aula <?= View::e($asistencia['aula']) ?></span></td>
                        <td><?= View::e((string) $asistencia['numero_horas']) ?></td>
                        <td>
                            <div class="actions">
                                <a class="button secondary" href="/asistencias/<?= View::e((string) $asistencia['id']) ?>">Ver</a>
                                <a class="button warning" href="/asistencias/<?= View::e((string) $asistencia['id']) ?>/editar">Editar</a>
                                <form method="post" action="/asistencias/<?= View::e((string) $asistencia['id']) ?>" onsubmit="return confirm('¿Eliminar este registro?');">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="danger" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
