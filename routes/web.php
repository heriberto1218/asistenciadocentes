<?php

use App\Http\Controllers\ClaseController;
use App\Http\Controllers\DocenteController;

$router->get('/', [ClaseController::class, 'create']);

$router->get('/docentes', [DocenteController::class, 'index']);
$router->get('/docentes/crear', [DocenteController::class, 'create']);
$router->post('/docentes', [DocenteController::class, 'store']);
$router->get('/docentes/{id}/editar', [DocenteController::class, 'edit']);
$router->put('/docentes/{id}', [DocenteController::class, 'update']);
$router->delete('/docentes/{id}', [DocenteController::class, 'destroy']);

$router->get('/clases', [ClaseController::class, 'index']);
$router->get('/clases/exportar-excel', [ClaseController::class, 'exportExcel']);
$router->get('/clases/crear', [ClaseController::class, 'create']);
$router->post('/clases', [ClaseController::class, 'store']);
