<?php

use App\Core\View;
use App\Http\Middleware\AuthMiddleware;

$active = $active ?? '';
$isAuthenticated = AuthMiddleware::isAuthenticated();
$isAdmin = AuthMiddleware::isAdmin();
$isAdminPage = strpos($_SERVER['REQUEST_URI'], '/admin') === 0;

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
            --admin-sidebar-width: 260px;
        }

        body {
            background: var(--cpu-soft);
            color: var(--cpu-ink);
        }

        .brand-image { width: 78px; height: 78px; object-fit: contain; border-radius: 4px; display: block; }
        .hero-logo { width: 110px; height: 110px; object-fit: contain; border-radius: 6px; box-shadow: 0 12px 30px rgba(0, 0, 0, .18); }
        .main-menu { background: var(--cpu-navy); }
        .main-menu .nav-link { color: #ffffff; font-size: 1.05rem; padding: 1.25rem 1rem; }
        .main-menu .nav-link.active, .main-menu .nav-link:hover { color: var(--cpu-cyan); }
        .hero-band { background: linear-gradient(90deg, rgba(0, 74, 163, .95), rgba(0, 160, 214, .88)), linear-gradient(135deg, #093b83, #08b7d6); color: #ffffff; min-height: 170px; display: flex; align-items: center; }
        .hero-band h1 { font-weight: 900; letter-spacing: 0; }
        .hero-badge { display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: rgba(18, 217, 239, .92); color: #061627; padding: 10px 14px; font-weight: 800; }
        
        .page-card { border: 0; border-radius: 8px; box-shadow: 0 18px 45px rgba(15, 23, 42, 0.09); }
        .section-title { font-size: .78rem; font-weight: 900; letter-spacing: .08em; text-transform: uppercase; color: var(--cpu-blue); }
        .form-control, .form-select { min-height: 46px; border-color: #dbe3ef; }
        .form-control:focus, .form-select:focus { border-color: var(--cpu-blue); box-shadow: 0 0 0 .2rem rgba(4, 95, 214, .14); }
        .input-group-text { background: #f8fafc; border-color: #dbe3ef; color: var(--cpu-navy); }
        
        .btn-primary { --bs-btn-bg: var(--cpu-navy); --bs-btn-border-color: var(--cpu-navy); --bs-btn-hover-bg: #17135f; --bs-btn-hover-border-color: #17135f; }
        .btn-info { --bs-btn-bg: var(--cpu-cyan); --bs-btn-border-color: var(--cpu-cyan); --bs-btn-color: #061627; --bs-btn-hover-bg: #0bbfd3; --bs-btn-hover-border-color: #0bbfd3; --bs-btn-hover-color: #061627; }
        
        .stat { border-left: 4px solid var(--cpu-cyan); background: #ffffff; border-radius: 8px; }
        
        .report-table { border: 1px solid #1f2937; }
        .report-table th, .report-table td { border: 1px solid #1f2937; vertical-align: middle; }
        .report-table thead th { background: #eef6ff; color: #111827; text-transform: uppercase; font-size: .78rem; text-align: center; }
        .report-table .total-row td { background: #f8fafc; font-weight: 900; text-transform: uppercase; }

        /* Admin Sidebar Layout Styles */
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar { width: var(--admin-sidebar-width); background: var(--cpu-navy); color: white; flex-shrink: 0; display: flex; flex-direction: column; transition: all 0.3s; position: fixed; height: 100vh; z-index: 1030; }
        .admin-sidebar-header { padding: 1.5rem; background: rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .admin-sidebar-nav { flex-grow: 1; padding: 1rem 0; overflow-y: auto; }
        .admin-sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 0.8rem 1.5rem; display: flex; align-items: center; gap: 0.75rem; transition: all 0.2s; border-left: 3px solid transparent; font-size: 0.95rem; }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { color: white; background: rgba(18, 217, 239, 0.1); border-left-color: var(--cpu-cyan); }
        .admin-main { flex-grow: 1; margin-left: var(--admin-sidebar-width); display: flex; flex-direction: column; min-height: 100vh; background: var(--cpu-soft); }
        .admin-topbar { background: white; padding: 1rem 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: flex-end; align-items: center; z-index: 1020; position: sticky; top: 0; }
        .admin-content { padding: 2rem; flex-grow: 1; }
        
        .toast-container { z-index: 1055; }
        .admin-login-link { opacity: .6; font-size: .88rem; transition: opacity .2s; }
        .admin-login-link:hover { opacity: 1; }
        @media (max-width: 991px) { .main-menu .nav-link { padding: .75rem 0; } }
    </style>
</head>
<body>

<?php if ($isAdminPage): ?>
    <!-- ADMIN LAYOUT WITH SIDEBAR -->
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <div class="d-flex align-items-center gap-3">
                    <img src="/assets/logo-cpu-unamba.jpeg" alt="Logo" class="rounded" style="width:42px;height:42px;object-fit:contain;background:white;padding:2px;">
                    <div>
                        <div class="fw-bold text-white lh-1">CPU UNAMBA</div>
                        <small style="color:var(--cpu-cyan);font-size:0.75rem;letter-spacing:0.5px;">Panel Admin</small>
                    </div>
                </div>
            </div>
            <nav class="admin-sidebar-nav">
                <div class="px-3 mb-2 text-uppercase fw-bold" style="font-size:0.65rem;color:rgba(255,255,255,0.4);letter-spacing:1px;">Principal</div>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') === 0 ? 'active' : '' ?>" href="/admin/dashboard">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                
                <div class="px-3 mb-2 mt-4 text-uppercase fw-bold" style="font-size:0.65rem;color:rgba(255,255,255,0.4);letter-spacing:1px;">Gestión</div>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/horas-dictadas') === 0 ? 'active' : '' ?>" href="/admin/horas-dictadas">
                    <i class="bi bi-pencil-square"></i> Administrar Horas
                </a>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/docentes') === 0 || $_SERVER['REQUEST_URI'] === '/docentes' ? 'active' : '' ?>" href="/docentes">
                    <i class="bi bi-people"></i> Gestionar Docentes
                </a>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/clases') === 0 && strpos($_SERVER['REQUEST_URI'], '/clases/exportar') === false ? 'active' : '' ?>" href="/clases">
                    <i class="bi bi-journal-text"></i> Todas las Clases
                </a>

                <div class="px-3 mb-2 mt-4 text-uppercase fw-bold" style="font-size:0.65rem;color:rgba(255,255,255,0.4);letter-spacing:1px;">Reportes</div>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/reportes/horas-docentes') === 0 && strpos($_SERVER['REQUEST_URI'], '/excel') === false ? 'active' : '' ?>" href="/admin/reportes/horas-docentes">
                    <i class="bi bi-bar-chart-line"></i> Reporte de Horas
                </a>
                <a class="nav-link" href="/admin/reportes/horas-docentes/excel">
                    <i class="bi bi-file-earmark-excel"></i> Exportar Horas (Excel)
                </a>
                <a class="nav-link" href="/clases/exportar-excel">
                    <i class="bi bi-download"></i> Exportar Clases (Excel)
                </a>
            </nav>
            <div class="p-3 border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                <a href="/" class="btn btn-outline-light btn-sm w-100 mb-2 py-2"><i class="bi bi-globe me-1"></i> Ir a Web Pública</a>
                <form method="POST" action="/logout">
                    <button type="submit" class="btn btn-danger btn-sm w-100 py-2"><i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión</button>
                </form>
            </div>
        </aside>
        
        <main class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted" style="font-size:0.9rem;"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?></span>
                    <div class="d-flex align-items-center gap-2 border-start ps-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;background:rgba(4,95,214,.1);color:var(--cpu-blue);">
                            <?= strtoupper(substr($_SESSION['user']['email'] ?? 'A', 0, 1)) ?>
                        </div>
                        <span class="fw-semibold text-dark"><?= View::e($_SESSION['user']['email'] ?? 'Admin'); ?></span>
                    </div>
                </div>
            </header>
            
            <div class="admin-content">
                <?= $content ?>
            </div>
        </main>
    </div>

<?php else: ?>
    <!-- PUBLIC LAYOUT -->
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
                    <div class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">
                        <?php if ($isAdmin): ?>
                            <a class="btn btn-info btn-sm px-3 py-2 text-dark fw-bold rounded-pill" href="/admin/dashboard">
                                <i class="bi bi-shield-lock-fill me-1"></i> Panel Admin
                            </a>
                        <?php endif; ?>

                        <?php if ($isAuthenticated): ?>
                            <span class="nav-link text-muted d-flex align-items-center gap-1 ms-lg-3">
                                <i class="bi bi-person-circle"></i> <?= View::e($_SESSION['user']['email']); ?>
                            </span>
                            <form method="POST" action="/logout" style="display: inline;">
                                <button type="submit" class="nav-link border-0 bg-transparent" style="cursor: pointer;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        <?php else: ?>
                            <a class="nav-link admin-login-link" href="/login" title="Acceso Administrador">
                                <i class="bi bi-lock"></i> Admin Login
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
<?php endif; ?>

<!-- TOAST NOTIFICATIONS -->
<div class="toast-container position-fixed top-0 end-0 p-4" style="margin-top: 10px;">
    <?php if (isset($_SESSION['flash']['success'])): ?>
        <div class="toast align-items-center text-bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fs-6 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
                    <?= View::e($_SESSION['flash']['success']); ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <?php unset($_SESSION['flash']['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['flash']['error'])): ?>
        <div class="toast align-items-center text-bg-danger border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fs-6 d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> 
                    <?= View::e($_SESSION['flash']['error']); ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <?php unset($_SESSION['flash']['error']); ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toastElList = document.querySelectorAll('.toast');
        const toastList = [...toastElList].map(toastEl => new bootstrap.Toast(toastEl, { delay: 4000 }));
        toastList.forEach(toast => toast.show());
    });
</script>
</body>
</html>
