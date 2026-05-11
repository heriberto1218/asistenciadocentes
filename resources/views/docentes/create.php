<?php

use App\Core\View;

?>
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="section-title">Modulo docentes</span>
                <h1 class="h3 fw-bold mb-1"><?= View::e($heading ?? 'Registrar docente') ?></h1>
                <p class="text-secondary mb-0"><?= View::e($description ?? 'Guarda la informacion del docente antes de registrar sus horas de clase.') ?></p>
            </div>
            <a class="btn btn-outline-secondary" href="/docentes">
                <i class="bi bi-list-ul me-1"></i> Ver docentes
            </a>
        </div>

        <form class="card page-card" method="post" action="<?= View::e($action ?? '/docentes') ?>">
            <?php if (($method ?? 'POST') !== 'POST'): ?>
                <input type="hidden" name="_method" value="<?= View::e($method) ?>">
            <?php endif; ?>
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="nombres">Nombres</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input class="form-control <?= isset($errors['nombres']) ? 'is-invalid' : '' ?>" id="nombres" name="nombres" value="<?= View::e($docente['nombres'] ?? '') ?>" placeholder="Ej. Rudy Teresa">
                            <?php if (isset($errors['nombres'])): ?><div class="invalid-feedback"><?= View::e($errors['nombres']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="apellidos">Apellidos</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                            <input class="form-control <?= isset($errors['apellidos']) ? 'is-invalid' : '' ?>" id="apellidos" name="apellidos" value="<?= View::e($docente['apellidos'] ?? '') ?>" placeholder="Ej. Ccahuana Roman">
                            <?php if (isset($errors['apellidos'])): ?><div class="invalid-feedback"><?= View::e($errors['apellidos']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="dni">DNI</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-credit-card-2-front"></i></span>
                            <input class="form-control <?= isset($errors['dni']) ? 'is-invalid' : '' ?>" id="dni" name="dni" value="<?= View::e($docente['dni'] ?? '') ?>" placeholder="Documento">
                            <?php if (isset($errors['dni'])): ?><div class="invalid-feedback"><?= View::e($errors['dni']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="telefono">Telefono</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input class="form-control" id="telefono" name="telefono" value="<?= View::e($docente['telefono'] ?? '') ?>" placeholder="Celular">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="correo">Correo</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control <?= isset($errors['correo']) ? 'is-invalid' : '' ?>" id="correo" name="correo" value="<?= View::e($docente['correo'] ?? '') ?>" placeholder="correo@ejemplo.com">
                            <?php if (isset($errors['correo'])): ?><div class="invalid-feedback"><?= View::e($errors['correo']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="especialidad">Especialidad</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                            <input class="form-control" id="especialidad" name="especialidad" value="<?= View::e($docente['especialidad'] ?? '') ?>" placeholder="Ej. Ecologia y medio ambiente">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 px-4 px-lg-5 pb-4 pb-lg-5">
                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                    <a class="btn btn-light border" href="/clases/crear">
                        <i class="bi bi-arrow-left me-1"></i> Volver
                    </a>
                    <button class="btn btn-primary px-4" type="submit">
                        <i class="bi bi-save me-1"></i> <?= View::e($buttonText ?? 'Guardar docente') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
