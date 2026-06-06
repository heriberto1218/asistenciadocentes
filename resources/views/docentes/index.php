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
    <div class="d-flex gap-2">
        <form method="GET" action="/docentes" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input class="form-control" type="search" name="search" placeholder="Buscar por nombre o apellido" value="<?= View::e($search ?? '') ?>">
                <?php if (!empty($search)): ?>
                    <a class="btn btn-outline-secondary" href="/docentes">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
        <a class="btn btn-primary" href="/docentes/crear">
            <i class="bi bi-person-plus me-1"></i> Nuevo docente
        </a>
    </div>
</div>

<?php if ($search !== '' && !$docentes): ?>
    <div class="alert alert-info d-flex align-items-center gap-2">
        <i class="bi bi-info-circle"></i> No se encontraron docentes con <strong>"<?= View::e($search) ?>"</strong>.
    </div>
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
                    <tr><td colspan="5" class="text-secondary p-4"><?= $search ? 'No se encontraron docentes con ese criterio.' : 'Aun no hay docentes registrados.' ?></td></tr>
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
                                <form method="post" action="/docentes/<?= View::e((string) $docente['id']) ?>" class="confirm-delete-form" data-name="<?= View::e($docente['nombres'] . ' ' . $docente['apellidos']) ?>">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-sm btn-outline-danger btn-delete" type="button">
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.confirm-delete-form').forEach(form => {
        const btn = form.querySelector('.btn-delete');
        if (btn) {
            btn.addEventListener('click', () => {
                const name = form.dataset.name;
                Swal.fire({
                    title: '¿Eliminar docente?',
                    text: `¿Estás seguro de que deseas eliminar a "${name}"? También se eliminarán todas sus clases registradas. Esta acción no se puede deshacer.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        }
    });
});
</script>
