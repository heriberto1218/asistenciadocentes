<?php

use App\Core\View;

$title = 'Iniciar Sesión - Administrador';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h1 class="h3 mb-4 text-center" style="color: #211b78;">
                        <i class="bi bi-lock"></i> Admin Login
                    </h1>

                    <?php if (isset($_SESSION['flash']['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= View::e($_SESSION['flash']['error']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['flash']['error']); ?>
                    <?php endif; ?>

                    <form method="POST" action="/authenticate">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                required
                                placeholder="admin@example.com"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Contraseña:</label>
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                required
                                placeholder="••••••••"
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn w-100"
                            style="background-color: #045fd6; color: white;"
                        >
                            <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <a href="/" class="text-decoration-none">
                            <i class="bi bi-house"></i> Volver al inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
