<?php

use App\Core\View;

$title = 'Acceso Docente';
?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <img src="/assets/logo-cpu-unamba.jpeg" alt="Logo" style="width:80px;height:80px;object-fit:contain;border-radius:6px;">
                        <h1 class="h4 mt-3" style="color:#211b78;">
                            <i class="bi bi-person-badge"></i> Acceso Docente
                        </h1>
                        <p class="text-muted small">Ingrese su DNI para acceder al panel</p>
                    </div>

                    <form method="POST" action="/docente/authenticate">
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI:</label>
                            <input type="text" class="form-control" id="dni" name="dni" required placeholder="12345678" maxlength="15" inputmode="numeric" pattern="[0-9]+" autocomplete="off">
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Contraseña (DNI):</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="Ingrese su DNI nuevamente" autocomplete="off">
                        </div>

                        <button type="submit" class="btn w-100 py-2" style="background: linear-gradient(135deg, #059669, #0891b2); color: white;">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <a href="/" class="text-decoration-none text-muted">
                            <i class="bi bi-house"></i> Volver al inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
