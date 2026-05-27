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

        <?php if (isset($errors['duplicate'])): ?>
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    Swal.fire({
                        icon: 'warning',
                        title: '¡Registro Duplicado!',
                        html: <?= json_encode($errors['duplicate']) ?>,
                        confirmButtonColor: '#dc3545'
                    });
                });
            </script>
        <?php endif; ?>

        <form class="card page-card" method="post" action="<?= View::e($action ?? '/docentes') ?>" id="docenteForm" novalidate>
            <?php if (($method ?? 'POST') !== 'POST'): ?>
                <input type="hidden" name="_method" value="<?= View::e($method) ?>">
            <?php endif; ?>
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="nombres">Nombres <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input class="form-control <?= isset($errors['nombres']) ? 'is-invalid' : '' ?>" id="nombres" name="nombres" value="<?= View::e($docente['nombres'] ?? '') ?>" placeholder="Ej. Rudy Teresa" required>
                            <?php if (isset($errors['nombres'])): ?><div class="invalid-feedback"><?= View::e($errors['nombres']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="apellidos">Apellidos <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                            <input class="form-control <?= isset($errors['apellidos']) ? 'is-invalid' : '' ?>" id="apellidos" name="apellidos" value="<?= View::e($docente['apellidos'] ?? '') ?>" placeholder="Ej. Ccahuana Roman" required>
                            <?php if (isset($errors['apellidos'])): ?><div class="invalid-feedback"><?= View::e($errors['apellidos']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="dni">DNI (8 dígitos) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-credit-card-2-front"></i></span>
                            <input class="form-control <?= isset($errors['dni']) ? 'is-invalid' : '' ?>" id="dni" name="dni" value="<?= View::e($docente['dni'] ?? '') ?>" placeholder="Ej. 12345678" required pattern="[0-9]{8}" maxlength="8" minlength="8" inputmode="numeric">
                            <?php if (isset($errors['dni'])): ?><div class="invalid-feedback"><?= View::e($errors['dni']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="telefono">Teléfono (9 dígitos) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input class="form-control <?= isset($errors['telefono']) ? 'is-invalid' : '' ?>" id="telefono" name="telefono" value="<?= View::e($docente['telefono'] ?? '') ?>" placeholder="Ej. 987654321" required pattern="[0-9]{9}" maxlength="9" minlength="9" inputmode="numeric">
                            <?php if (isset($errors['telefono'])): ?><div class="invalid-feedback"><?= View::e($errors['telefono']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="correo">Correo Electrónico <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control <?= isset($errors['correo']) ? 'is-invalid' : '' ?>" id="correo" name="correo" value="<?= View::e($docente['correo'] ?? '') ?>" placeholder="correo@ejemplo.com" required>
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
                    <a class="btn btn-light border" href="/docentes">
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('docenteForm');
    if (form) {
        // Form submit handler with SweetAlert2 pop-up alerts
        form.addEventListener('submit', (e) => {
            const nombres = document.getElementById('nombres').value.trim();
            const apellidos = document.getElementById('apellidos').value.trim();
            const dni = document.getElementById('dni').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const correo = document.getElementById('correo').value.trim();

            let errors = [];

            if (!nombres) {
                errors.push("Los nombres son obligatorios.");
            }
            if (!apellidos) {
                errors.push("Los apellidos son obligatorios.");
            }

            // DNI validation (8 numeric digits)
            if (!dni) {
                errors.push("El DNI es obligatorio.");
            } else if (!/^[0-9]{8}$/.test(dni)) {
                errors.push("El DNI debe tener exactamente 8 dígitos numéricos.");
            }

            // Telephone validation (9 numeric digits)
            if (!telefono) {
                errors.push("El teléfono es obligatorio.");
            } else if (!/^[0-9]{9}$/.test(telefono)) {
                errors.push("El teléfono debe tener exactamente 9 dígitos numéricos.");
            }

            // Email validation (simple regex)
            if (!correo) {
                errors.push("El correo es obligatorio.");
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
                errors.push("Debe ingresar un correo electrónico válido.");
            }

            if (errors.length > 0) {
                e.preventDefault();
                
                Swal.fire({
                    icon: 'error',
                    title: 'Errores de validación',
                    html: `<div class="text-start">Por favor corrija los siguientes errores para continuar:<br><br>${errors.map(err => "• " + err).join("<br>")}</div>`,
                    confirmButtonColor: '#dc3545'
                });
                
                // Add is-invalid visual classes dynamically to inputs for better UX
                if (!nombres) document.getElementById('nombres').classList.add('is-invalid');
                else document.getElementById('nombres').classList.remove('is-invalid');
                
                if (!apellidos) document.getElementById('apellidos').classList.add('is-invalid');
                else document.getElementById('apellidos').classList.remove('is-invalid');
                
                if (!dni || !/^[0-9]{8}$/.test(dni)) document.getElementById('dni').classList.add('is-invalid');
                else document.getElementById('dni').classList.remove('is-invalid');
                
                if (!telefono || !/^[0-9]{9}$/.test(telefono)) document.getElementById('telefono').classList.add('is-invalid');
                else document.getElementById('telefono').classList.remove('is-invalid');
                
                if (!correo || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) document.getElementById('correo').classList.add('is-invalid');
                else document.getElementById('correo').classList.remove('is-invalid');
            }
        });

        // Real-time digit restriction for DNI and Telephone
        const dniInput = document.getElementById('dni');
        const telInput = document.getElementById('telefono');

        if (dniInput) {
            dniInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
            });
        }

        if (telInput) {
            telInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
            });
        }
    }
});
</script>
