<?php

use App\Core\View;
use App\Http\Middleware\AuthMiddleware;

$active = $active ?? '';
$isAuthenticated = AuthMiddleware::isAuthenticated();
$isAdmin = AuthMiddleware::isAdmin();

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::e($title ?? 'Control de asistencia') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --cpu-navy: #211b78;
            --cpu-blue: #045fd6;
            --cpu-cyan: #12d9ef;
            --cpu-ink: #111827;
            --cpu-soft: #f4f7fb;
        }

        body {
            background: var(--cpu-soft);
            color: var(--cpu-ink);
        }

        .brand-image {
            width: 78px;
            height: 78px;
            object-fit: contain;
            border-radius: 4px;
            display: block;
        }

        .hero-logo {
            width: 110px;
            height: 110px;
            object-fit: contain;
            border-radius: 6px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .18);
        }

        .main-menu {
            background: var(--cpu-navy);
        }

        .main-menu .nav-link {
            color: #ffffff;
            font-size: 1.05rem;
            padding: 1.25rem 1rem;
        }

        .main-menu .nav-link.active,
        .main-menu .nav-link:hover {
            color: var(--cpu-cyan);
        }

        .hero-band {
            background:
                linear-gradient(90deg, rgba(0, 74, 163, .95), rgba(0, 160, 214, .88)),
                linear-gradient(135deg, #093b83, #08b7d6);
            color: #ffffff;
            min-height: 170px;
            display: flex;
            align-items: center;
        }

        .hero-band h1 {
            font-weight: 900;
            letter-spacing: 0;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 8px;
            background: rgba(18, 217, 239, .92);
            color: #061627;
            padding: 10px 14px;
            font-weight: 800;
        }

        .page-card {
            border: 0;
            border-radius: 8px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.09);
        }

        .section-title {
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--cpu-blue);
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border-color: #dbe3ef;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--cpu-blue);
            box-shadow: 0 0 0 .2rem rgba(4, 95, 214, .14);
        }

        .input-group-text {
            background: #f8fafc;
            border-color: #dbe3ef;
            color: var(--cpu-navy);
        }

        .btn-primary {
            --bs-btn-bg: var(--cpu-navy);
            --bs-btn-border-color: var(--cpu-navy);
            --bs-btn-hover-bg: #17135f;
            --bs-btn-hover-border-color: #17135f;
        }

        .btn-info {
            --bs-btn-bg: var(--cpu-cyan);
            --bs-btn-border-color: var(--cpu-cyan);
            --bs-btn-color: #061627;
            --bs-btn-hover-bg: #0bbfd3;
            --bs-btn-hover-border-color: #0bbfd3;
            --bs-btn-hover-color: #061627;
        }

        .stat {
            border-left: 4px solid var(--cpu-cyan);
            background: #ffffff;
            border-radius: 8px;
        }

        .report-table {
            border: 1px solid #1f2937;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #1f2937;
            vertical-align: middle;
        }

        .report-table thead th {
            background: #eef6ff;
            color: #111827;
            text-transform: uppercase;
            font-size: .78rem;
            text-align: center;
        }

        .report-table .total-row td {
            background: #f8fafc;
            font-weight: 900;
            text-transform: uppercase;
        }

        @media (max-width: 991px) {
            .main-menu .nav-link {
                padding: .75rem 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg main-menu navbar-dark">
            <div class="container">
                <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir navegacion">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <div class="navbar-nav mx-auto gap-lg-4">
                        <a class="nav-link <?= $active === 'docentes' ? 'active fw-bold' : '' ?>" href="/docentes/crear">
                            <i class="bi bi-person-plus me-1"></i> Registrar docente
                        </a>
                        <a class="nav-link <?= $active === 'clases' ? 'active fw-bold' : '' ?>" href="/clases/crear">
                            <i class="bi bi-clock-history me-1"></i> Registrar clase
                        </a>
                        <a class="nav-link <?= $active === 'registros' ? 'active fw-bold' : '' ?>" href="/clases">
                            <i class="bi bi-table me-1"></i> Registros
                        </a>
                    </div>
                    <div class="navbar-nav ms-auto gap-lg-2">
                        <?php if ($isAdmin): ?>
                            <a class="nav-link" href="/admin/dashboard" title="Panel de Administración">
                                <i class="bi bi-shield-lock"></i> Admin
                            </a>
                        <?php endif; ?>

                        <?php if ($isAuthenticated): ?>
                            <span class="nav-link text-muted">
                                <i class="bi bi-person-circle"></i> <?= View::e($_SESSION['user']['email']); ?>
                            </span>
                            <form method="POST" action="/logout" style="display: inline;">
                                <button type="submit" class="nav-link border-0 bg-transparent" style="cursor: pointer;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        <?php else: ?>
                            <a class="nav-link" href="/login">
                                <i class="bi bi-box-arrow-in-right"></i> Admin Login
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <section class="hero-band">
            <div class="container py-4">
                <div class="row align-items-center g-3">
                    <div class="col-lg-7">
                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
                            <img class="hero-logo" src="/assets/logo-cpu-unamba.jpeg" alt="Logo CPU UNAMBA">
                            <div>
                                <h1 class="display-5 mb-2">CENTRO PREUNIVERSITARIO</h1>
                                <p class="lead mb-0">Sistema de control de asistencia y horas dictadas.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 text-lg-end">
                        <span class="hero-badge"><i class="bi bi-calendar-check"></i> Registro academico</span>
                    </div>
                </div>
            </div>
        </section>
    </header>

    <main class="container py-4 py-lg-5">
        <?= $content ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
