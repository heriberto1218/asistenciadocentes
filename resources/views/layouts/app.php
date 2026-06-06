<?php

use App\Core\View;
use App\Http\Middleware\AuthMiddleware;
use App\Models\Notificacion;

$active = $active ?? '';
$isAuthenticated = AuthMiddleware::isAuthenticated();
$isAdmin = AuthMiddleware::isAdmin();
$isDocente = AuthMiddleware::isDocente();
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isAdminPage = $requestPath === '/admin' || strpos($requestPath, '/admin/') === 0;
$isDocenteLoginPage = $requestPath === '/docente/login';
$isDocentePage = !$isDocenteLoginPage && ($requestPath === '/docente' || strpos($requestPath, '/docente/') === 0);
$isDocenteRegisterPage = $requestPath === '/docentes/crear';

// Cargar notificaciones para admin
$_notifCount = 0;
$_notifItems = [];
if ($isAdmin && $isAdminPage) {
    try {
        $_notifCount = $totalNotificaciones ?? Notificacion::contarNoLeidas();
        $_notifItems = Notificacion::noLeidas();
    } catch (\Throwable $e) {
        // tabla aún no existe
    }
}

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::e($title ?? 'Control de asistencia') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .hero-logo { width: 136px; height: 136px; object-fit: cover; border-radius: 8px; box-shadow: 0 16px 34px rgba(0, 0, 0, .2); }
        .main-menu { background: var(--cpu-navy); }
        .main-menu .nav-link { color: #ffffff; font-size: 1.15rem; padding: 1.55rem 1rem; font-weight: 500; }
        .main-menu .nav-link.active, .main-menu .nav-link:hover { color: var(--cpu-cyan); }
        .main-menu .admin-login-link { color: rgba(255,255,255,.72); font-weight: 600; }
        .hero-band { background: linear-gradient(90deg, #065cae 0%, #0bb5d4 100%); color: #ffffff; min-height: 250px; display: flex; align-items: center; }
        .hero-shell { width: min(100% - 3rem, 1600px); margin: 0 auto; }
        .hero-band h1 { font-weight: 900; letter-spacing: 0; line-height: 1.16; }
        .hero-badge { display: inline-flex; align-items: center; gap: 10px; border-radius: 8px; background: rgba(18, 217, 239, .92); color: #061627; padding: 14px 18px; font-size: 1.05rem; font-weight: 800; }
        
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
        @media (max-width: 991px) {
            .main-menu .nav-link { padding: .75rem 0; }
            .hero-logo { width: 96px; height: 96px; }
            .hero-band { min-height: 230px; }
        }

        /* Notification bell */
        .notif-bell { position: relative; cursor: pointer; font-size: 1.25rem; color: #6b7280; transition: color .2s; }
        .notif-bell:hover { color: var(--cpu-blue); }
        .notif-badge { position: absolute; top: -6px; right: -8px; min-width: 18px; height: 18px; border-radius: 50%; background: #ef4444; color: #fff; font-size: .65rem; font-weight: 700; display: flex; align-items: center; justify-content: center; line-height: 1; padding: 0 4px; animation: notifPulse 2s ease-in-out infinite; }
        @keyframes notifPulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }
        .notif-dropdown { width: 380px; max-height: 420px; overflow-y: auto; border: 0; box-shadow: 0 20px 50px rgba(0,0,0,.15); border-radius: 12px; padding: 0; }
        .notif-dropdown .notif-header { padding: 14px 16px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; background: #f9fafb; border-radius: 12px 12px 0 0; }
        .notif-dropdown .notif-item { padding: 12px 16px; border-bottom: 1px solid #f3f4f6; transition: background .15s; cursor: pointer; }
        .notif-dropdown .notif-item:hover { background: #f0f7ff; }
        .notif-dropdown .notif-item:last-child { border-bottom: 0; }
        .notif-dropdown .notif-empty { padding: 30px 16px; text-align: center; color: #9ca3af; }
    </style>
</head>
<body>

<?php if ($isDocentePage): ?>
    <!-- DOCENTE LAYOUT WITH SIDEBAR -->
    <?php
        $docenteNombres = $_SESSION['user']['docente_nombres'] ?? '';
        $docenteApellidos = $_SESSION['user']['docente_apellidos'] ?? '';
        $docenteDisplay = trim($docenteNombres . ' ' . $docenteApellidos);
        if (empty($docenteDisplay)) {
            $docenteDisplay = $_SESSION['user']['email'] ?? 'Docente';
        }
    ?>
    <style>
        .docente-sidebar { background: linear-gradient(180deg, #065f46, #0e7490) !important; }
        .docente-sidebar .nav-link:hover,
        .docente-sidebar .nav-link.active { background: rgba(255,255,255,0.1); border-left-color: #34d399; }
        .docente-topbar { border-bottom: 3px solid #059669; }
    </style>
    <div class="admin-layout">
        <aside class="admin-sidebar docente-sidebar">
            <div class="admin-sidebar-header">
                <div class="d-flex align-items-center gap-3">
                    <img src="/assets/logo-cpu-unamba.jpeg" alt="Logo" class="rounded" style="width:42px;height:42px;object-fit:contain;background:white;padding:2px;">
                    <div>
                        <div class="fw-bold text-white lh-1">CPU UNAMBA</div>
                        <small style="color:#34d399;font-size:0.75rem;letter-spacing:0.5px;">Panel Docente</small>
                    </div>
                </div>
            </div>
            <nav class="admin-sidebar-nav">
                <div class="px-3 mb-2 text-uppercase fw-bold" style="font-size:0.65rem;color:rgba(255,255,255,0.5);letter-spacing:1px;">Principal</div>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/docente/dashboard') === 0 ? 'active' : '' ?>" href="/docente/dashboard">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/docente/mis-clases') === 0 ? 'active' : '' ?>" href="/docente/mis-clases">
                    <i class="bi bi-journal-text"></i> Mis Clases
                </a>
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/docente/mi-perfil') === 0 ? 'active' : '' ?>" href="/docente/mi-perfil">
                    <i class="bi bi-person"></i> Mi Perfil
                </a>

                <div class="px-3 mb-2 mt-4 text-uppercase fw-bold" style="font-size:0.65rem;color:rgba(255,255,255,0.5);letter-spacing:1px;">Acciones</div>
                <a class="nav-link" href="/clases/crear">
                    <i class="bi bi-clock-history"></i> Registrar Clase
                </a>
                <a class="nav-link" href="/justificaciones/crear">
                    <i class="bi bi-file-earmark-text"></i> Justificar Permiso
                </a>
            </nav>
            <div class="p-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
                <a href="/" class="btn btn-outline-light btn-sm w-100 mb-2 py-2"><i class="bi bi-globe me-1"></i> Ir a Web Pública</a>
                <form method="POST" action="/logout">
                    <button type="submit" class="btn btn-danger btn-sm w-100 py-2"><i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar docente-topbar">
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted" style="font-size:0.9rem;"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?></span>
                    <div class="d-flex align-items-center gap-2 border-start ps-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width:36px;height:36px;background:linear-gradient(135deg,#059669,#0891b2);">
                            <?= strtoupper(substr($docenteNombres, 0, 1)) . strtoupper(substr($docenteApellidos, 0, 1)) ?>
                        </div>
                        <span class="fw-semibold text-dark"><?= View::e($docenteDisplay) ?></span>
                    </div>
                </div>
            </header>

            <div class="admin-content">
                <?= $content ?>
            </div>
        </main>
    </div>

<?php elseif ($isAdminPage): ?>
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
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/justificaciones') === 0 && strpos($_SERVER['REQUEST_URI'], '/justificaciones/crear') === false ? 'active' : '' ?>" href="/justificaciones">
                    <i class="bi bi-file-earmark-text"></i> Justificaciones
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

                    <!-- Notification Bell -->
                    <div class="dropdown border-start ps-3">
                        <a class="notif-bell text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" id="notifBellBtn">
                            <i class="bi bi-bell-fill"></i>
                            <?php if ($_notifCount > 0): ?>
                                <span class="notif-badge" id="notifBadge"><?= $_notifCount > 99 ? '99+' : $_notifCount ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notif-dropdown" aria-labelledby="notifBellBtn">
                            <div class="notif-header">
                                <span class="fw-bold" style="font-size:.95rem;"><i class="bi bi-bell me-1"></i> Notificaciones</span>
                                <?php if ($_notifCount > 0): ?>
                                    <form method="POST" action="/admin/notificaciones/leer-todas" style="display:inline;">
                                        <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0" style="font-size:.8rem;">Marcar todas leidas</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                            <?php if (empty($_notifItems)): ?>
                                <div class="notif-empty">
                                    <i class="bi bi-bell-slash" style="font-size:2rem;display:block;margin-bottom:8px;color:#d1d5db;"></i>
                                    No hay notificaciones nuevas
                                </div>
                            <?php else: ?>
                                <?php foreach ($_notifItems as $notif): ?>
                                    <?php
                                        $urlArchivo = '';
                                        if ($notif['clase_id']) {
                                            $urlArchivo = '/admin/justificaciones/' . (int) $notif['clase_id'] . '/archivo';
                                        } elseif ($notif['justificacion_id']) {
                                            $urlArchivo = '/justificaciones/' . (int) $notif['justificacion_id'] . '/archivo';
                                        }
                                    ?>
                                    <div class="notif-item" data-notif-id="<?= (int) $notif['id'] ?>"
                                         data-dni="<?= View::e($notif['justificacion_dni'] ?? '') ?>"
                                         data-nombres="<?= View::e($notif['justificacion_nombres'] ?? '') ?>"
                                         data-apellidos="<?= View::e($notif['justificacion_apellidos'] ?? '') ?>"
                                         data-telefono="<?= View::e($notif['justificacion_telefono'] ?? '') ?>"
                                         data-motivo="<?= View::e($notif['justificacion_motivo'] ?? '') ?>"
                                         data-clase="<?= View::e($notif['justificacion_clase'] ?? '') ?>"
                                         data-aula="<?= View::e($notif['justificacion_aula'] ?? '') ?>"
                                         data-archivo="<?= View::e($notif['justificacion_archivo_nombre'] ?? '') ?>"
                                         data-url="<?= $urlArchivo ?>">
                                        <div class="d-flex align-items-start gap-2">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-1" style="width:32px;height:32px;background:rgba(239,68,68,.1);">
                                                <i class="bi bi-file-earmark-text" style="color:#ef4444;font-size:.9rem;"></i>
                                            </div>
                                            <div style="min-width:0;">
                                                <div class="fw-semibold" style="font-size:.85rem;"><?= View::e($notif['titulo']) ?></div>
                                                <div class="text-secondary" style="font-size:.8rem;line-height:1.3;"><?= View::e($notif['mensaje']) ?></div>
                                                <div class="text-muted mt-1" style="font-size:.7rem;"><i class="bi bi-clock me-1"></i><?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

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
                        <a class="nav-link <?= $active === 'justificaciones' ? 'active fw-bold' : '' ?>" href="/justificaciones/crear">
                            <i class="bi bi-file-earmark-text me-1"></i> Justificacion
                        </a>
                        <a class="nav-link <?= $active === 'registros' ? 'active fw-bold' : '' ?>" href="/clases">
                            <i class="bi bi-table me-1"></i> Registros
                        </a>
                    </div>
                    <div class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">
                        <?php if ($isAdmin && !$isDocenteRegisterPage): ?>
                            <a class="btn btn-info btn-sm px-3 py-2 text-dark fw-bold rounded-pill" href="/admin/dashboard">
                                <i class="bi bi-shield-lock-fill me-1"></i> Panel Admin
                            </a>
                        <?php endif; ?>

                        <?php if ($isAuthenticated && !$isDocenteRegisterPage): ?>
                            <span class="nav-link text-muted d-flex align-items-center gap-1 ms-lg-3">
                                <i class="bi bi-person-circle"></i> <?= View::e($_SESSION['user']['email']); ?>
                            </span>
                            <form method="POST" action="/logout" style="display: inline;">
                                <button type="submit" class="nav-link border-0 bg-transparent" style="cursor: pointer;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        <?php else: ?>
                            <a class="nav-link admin-login-link me-2 <?= $isDocenteLoginPage ? 'active fw-bold' : '' ?>" href="/docente/login" title="Acceso Docente">
                                <i class="bi bi-person-badge"></i> Docente Login
                            </a>
                            <a class="nav-link admin-login-link <?= $requestPath === '/login' ? 'active fw-bold' : '' ?>" href="/login" title="Acceso Administrador">
                                <i class="bi bi-lock"></i> Admin Login
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <section class="hero-band">
            <div class="hero-shell py-4">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
                            <img class="hero-logo" src="/assets/logo-cpu-unamba.jpeg" alt="Logo CPU UNAMBA">
                            <div>
                                <h1 class="display-3 mb-3">CENTRO<br>PREUNIVERSITARIO</h1>
                                <p class="lead mb-0">Sistema de control de asistencia y horas dictadas.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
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

<!-- SWEETALERT2 NOTIFICATIONS -->
<!-- SWEETALERT2 NOTIFICATIONS -->
<?php
$flashSuccess = $_SESSION['flash']['success'] ?? null;
$flashError = $_SESSION['flash']['error'] ?? null;
$flashWarning = $_SESSION['flash']['warning'] ?? null;
$flashInfo = $_SESSION['flash']['info'] ?? null;
unset($_SESSION['flash']);
?>

<?php if ($flashSuccess): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'success',
                title: '¡Operación Exitosa!',
                text: <?= json_encode($flashSuccess); ?>,
                confirmButtonColor: 'var(--cpu-navy)',
                iconColor: 'var(--cpu-blue)',
                timer: 4000,
                timerProgressBar: true,
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'btn btn-primary px-4 py-2 fw-semibold'
                }
            });
        });
    </script>
<?php endif; ?>

<?php if ($flashError): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: '¡Ha ocurrido un error!',
                text: <?= json_encode($flashError); ?>,
                confirmButtonColor: '#dc3545',
                timer: 5000,
                timerProgressBar: true,
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'btn btn-danger px-4 py-2 fw-semibold'
                }
            });
        });
    </script>
<?php endif; ?>

<?php if ($flashWarning): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'warning',
                title: 'Atencion requerida',
                text: <?= json_encode($flashWarning); ?>,
                confirmButtonColor: '#dc3545',
                iconColor: '#dc3545',
                timer: 5000,
                timerProgressBar: true,
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'btn btn-danger px-4 py-2 fw-semibold'
                }
            });
        });
    </script>
<?php endif; ?>

<?php if ($flashInfo): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'info',
                title: 'Informacion',
                text: <?= json_encode($flashInfo); ?>,
                confirmButtonColor: 'var(--cpu-navy)',
                iconColor: 'var(--cpu-blue)',
                timer: 4500,
                timerProgressBar: true,
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'btn btn-primary px-4 py-2 fw-semibold'
                }
            });
        });
    </script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function(ch) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch];
        });
    }

    // Click en notificacion -> mostrar detalle de justificacion
    document.querySelectorAll('.notif-item').forEach(function(item) {
        item.addEventListener('click', function() {
            var notifId = this.dataset.notifId;
            var dni = this.dataset.dni;
            var nombres = this.dataset.nombres;
            var apellidos = this.dataset.apellidos;
            var telefono = this.dataset.telefono;
            var motivo = this.dataset.motivo;
            var clase = this.dataset.clase;
            var aula = this.dataset.aula;
            var archivo = this.dataset.archivo;
            var url = this.dataset.url;

            if (!dni && !nombres && !apellidos) {
                // No es una justificacion, solo marcar como leida
                marcarLeida(notifId);
                return;
            }

            var fileHtml = archivo
                ? '<a class="btn btn-primary mt-3" href="' + url + '" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i> Ver / descargar archivo</a>'
                : '<span class="badge text-bg-secondary mt-3">Sin archivo adjunto</span>';

            Swal.fire({
                title: 'Justificacion de permiso',
                html: '<div class="text-start">'
                    + '<div class="row g-2">'
                    + '<div class="col-sm-4"><strong>DNI:</strong><br>' + escapeHtml(dni) + '</div>'
                    + '<div class="col-sm-8"><strong>Nombres y apellidos:</strong><br>' + escapeHtml(nombres) + ' ' + escapeHtml(apellidos) + '</div>'
                    + '<div class="col-sm-4"><strong>Telefono:</strong><br>' + escapeHtml(telefono) + '</div>'
                    + '<div class="col-sm-5"><strong>Clase a dictar:</strong><br>' + escapeHtml(clase) + '</div>'
                    + '<div class="col-sm-3"><strong>Aula:</strong><br>' + escapeHtml(aula) + '</div>'
                    + '<div class="col-12"><strong>Motivo de permiso:</strong><br>' + escapeHtml(motivo) + '</div>'
                    + '<div class="col-12"><strong>Archivo:</strong><br>' + escapeHtml(archivo || 'Sin archivo') + '</div>'
                    + '</div>'
                    + fileHtml
                    + '</div>',
                width: 760,
                confirmButtonColor: 'var(--cpu-navy)',
                confirmButtonText: 'Cerrar',
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'btn btn-primary px-4'
                }
            }).then(function() {
                marcarLeida(notifId);
            });
        });
    });

    function marcarLeida(id) {
        fetch('/admin/notificaciones/' + id + '/leer', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (data.ok) {
                var badge = document.getElementById('notifBadge');
                if (badge) {
                    var count = parseInt(badge.textContent);
                    if (count > 1) {
                        badge.textContent = count - 1;
                    } else {
                        badge.remove();
                        location.reload();
                    }
                }
            }
        });
    }
});
</script>
</body>
</html>
