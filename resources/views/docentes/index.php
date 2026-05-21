<?php

use App\Core\View;
use App\Http\Middleware\AuthMiddleware;

$isAdmin = AuthMiddleware::isAdmin();

?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <span class="section-title">Docentes registrados</span>
        <h1 class="h3 fw-bold mb-1">Docentes</h1>
        <p class="text-secondary mb-0">Lista de docentes disponibles para registrar clases dictadas.</p>
    </div>
    <a class="btn btn-primary" href="/docentes/crear">
        <i class="bi bi-person-plus me-1"></i> Nuevo docente
    </a>
</div>

<?php if ($flash): ?>
    <div class="alert alert-success shadow-sm"><i class="bi bi-check-circle me-1"></i><?= View::e($flash) ?></div>
<?php endif; ?>

<div class="card page-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Docente</th>
                    <th>DNI</th>
                    <th>Contacto</th>
                    <th>Especialidad</th>
                    <?php if ($isAdmin): ?>
                        <th class="text-end">Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!$docentes): ?>
                    <tr><td colspan="5" class="text-secondary p-4">Aun no hay docentes registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($docentes as $docente): ?>
                    <tr>
                        <td class="fw-semibold"><?= View::e($docente['apellidos'] . ', ' . $docente['nombres']) ?></td>
                        <td><?= View::e($docente['dni']) ?></td>
                        <td>
                            <div><?= View::e($docente['telefono'] ?? '') ?></div>
                            <small class="text-secondary"><?= View::e($docente['correo'] ?? '') ?></small>
                        </td>
                        <td><?= View::e($docente['especialidad'] ?? '') ?></td>
                        <?php if ($isAdmin): ?>
                        <td>
                            <div class="d-flex justify-content-end gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="/docentes/<?= View::e((string) $docente['id']) ?>/editar">
                                    <i class="bi bi-pencil-square me-1"></i> Editar
                                </a>
                                <form method="post" action="/docentes/<?= View::e((string) $docente['id']) ?>" onsubmit="return confirm('¿Eliminar este docente? Tambien se eliminaran sus clases registradas.');">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        <i class="bi bi-trash me-1"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
