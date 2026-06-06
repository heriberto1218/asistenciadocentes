<?php

use App\Http\Controllers\ClaseController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JustificacionController;
use App\Http\Controllers\DocentePanelController;

$router->get('/', [ClaseController::class, 'create']);

// Auth routes
$router->get('/login', [AuthController::class, 'login']);
$router->post('/authenticate', [AuthController::class, 'authenticate']);
$router->post('/logout', [AuthController::class, 'logout']);

// Docentes routes
$router->get('/docentes', [DocenteController::class, 'index']);
$router->get('/docentes/crear', [DocenteController::class, 'create']);
$router->post('/docentes', [DocenteController::class, 'store']);
$router->get('/docentes/{id}/editar', [DocenteController::class, 'edit']);
$router->put('/docentes/{id}', [DocenteController::class, 'update']);
$router->delete('/docentes/{id}', [DocenteController::class, 'destroy']);

// Clases routes (exportar-excel requiere admin)
$router->get('/clases', [ClaseController::class, 'index']);
$router->get('/clases/exportar-excel', [ClaseController::class, 'exportExcel']);
$router->get('/clases/crear', [ClaseController::class, 'create']);
$router->post('/clases', [ClaseController::class, 'store']);

// Justificaciones routes (standalone, no requiere clase)
$router->get('/justificaciones', [JustificacionController::class, 'index']);
$router->get('/justificaciones/crear', [JustificacionController::class, 'create']);
$router->post('/justificaciones', [JustificacionController::class, 'store']);
$router->get('/justificaciones/exportar-excel', [JustificacionController::class, 'exportExcel']);
$router->get('/justificaciones/{id}/archivo', [JustificacionController::class, 'downloadArchivo']);

// Admin routes
$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
$router->get('/admin/horas-dictadas', [AdminController::class, 'manageHours']);
$router->post('/admin/horas-dictadas', [AdminController::class, 'storeHours']);
$router->get('/admin/horas-dictadas/{id}/editar', [AdminController::class, 'editHours']);
$router->put('/admin/horas-dictadas/{id}', [AdminController::class, 'updateHours']);
$router->delete('/admin/horas-dictadas/{id}', [AdminController::class, 'destroyHours']);
$router->get('/admin/justificaciones/{id}/archivo', [AdminController::class, 'downloadJustification']);
$router->get('/admin/reportes/horas-docentes', [AdminController::class, 'teacherHoursReport']);
$router->get('/admin/reportes/horas-docentes/excel', [AdminController::class, 'exportTeacherHoursExcel']);
$router->get('/admin/docentes/{id}', [AdminController::class, 'teacherDetail']);
$router->get('/admin/docentes/{id}/excel', [AdminController::class, 'exportTeacherDetailExcel']);

// Settings routes
$router->post('/admin/settings/toggle-working-hours', [AdminController::class, 'toggleWorkingHours']);
$router->post('/admin/settings/update-working-hours', [AdminController::class, 'updateWorkingHours']);

// Notifications routes
$router->post('/admin/notificaciones/leer-todas', [AdminController::class, 'markAllNotificationsRead']);
$router->post('/admin/notificaciones/{id}/leer', [AdminController::class, 'markNotificationRead']);

// Docente Panel routes
$router->get('/docente/login', [AuthController::class, 'docenteLogin']);
$router->post('/docente/authenticate', [AuthController::class, 'docenteAuthenticate']);
$router->get('/docente/dashboard', [DocentePanelController::class, 'dashboard']);
$router->get('/docente/mis-clases', [DocentePanelController::class, 'misClases']);
$router->get('/docente/clases/{id}', [DocentePanelController::class, 'detalleClase']);
$router->get('/docente/clases/{id}/editar', [DocentePanelController::class, 'editClase']);
$router->put('/docente/clases/{id}', [DocentePanelController::class, 'updateClase']);
$router->delete('/docente/clases/{id}', [DocentePanelController::class, 'destroyClase']);
$router->get('/docente/mi-perfil', [DocentePanelController::class, 'miPerfil']);
