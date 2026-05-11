<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\View;
use App\Models\Asistencia;

final class AsistenciaController
{
    public function index(): string
    {
        $search = trim((string) ($_GET['buscar'] ?? ''));
        return View::render('asistencias/index', [
            'title' => 'Control de asistencia',
            'asistencias' => Asistencia::all($search ?: null),
            'totalHoras' => Asistencia::totalHoras($search ?: null),
            'search' => $search,
            'flash' => $this->flash(),
        ]);
    }

    public function create(): string
    {
        return View::render('asistencias/create', [
            'title' => 'Nueva asistencia',
            'asistencia' => $this->defaults(),
            'errors' => [],
            'action' => '/asistencias',
            'method' => 'POST',
        ]);
    }

    public function store(): string
    {
        $data = $_POST;
        $errors = Asistencia::validate($data);

        if ($errors) {
            http_response_code(422);
            return View::render('asistencias/create', [
                'title' => 'Nueva asistencia',
                'asistencia' => $data,
                'errors' => $errors,
                'action' => '/asistencias',
                'method' => 'POST',
            ]);
        }

        Asistencia::create($data);
        $this->redirect('/asistencias', 'Registro guardado correctamente.');
    }

    public function show(string $id): string
    {
        $asistencia = $this->findOrFail((int) $id);
        $yearMonth = date('Y-m', strtotime($asistencia['fecha']));

        return View::render('asistencias/show', [
            'title' => 'Formato de asistencia',
            'asistencia' => $asistencia,
            'totalMes' => Asistencia::totalHorasMes($yearMonth),
        ]);
    }

    public function edit(string $id): string
    {
        return View::render('asistencias/edit', [
            'title' => 'Editar asistencia',
            'asistencia' => $this->findOrFail((int) $id),
            'errors' => [],
            'action' => '/asistencias/' . $id,
            'method' => 'PUT',
        ]);
    }

    public function update(string $id): string
    {
        $data = $_POST;
        $errors = Asistencia::validate($data);

        if ($errors) {
            http_response_code(422);
            return View::render('asistencias/edit', [
                'title' => 'Editar asistencia',
                'asistencia' => $data + ['id' => $id],
                'errors' => $errors,
                'action' => '/asistencias/' . $id,
                'method' => 'PUT',
            ]);
        }

        Asistencia::update((int) $id, $data);
        $this->redirect('/asistencias/' . $id, 'Registro actualizado correctamente.');
    }

    public function destroy(string $id): void
    {
        Asistencia::delete((int) $id);
        $this->redirect('/asistencias', 'Registro eliminado correctamente.');
    }

    private function defaults(): array
    {
        return [
            'docente' => 'RUDY TERESA CCAHUANA ROMAN',
            'asignatura' => 'ECOLOGIA Y MEDIO AMBIENTE',
            'dia' => '',
            'tema' => '',
            'fecha' => date('Y-m-d'),
            'hora_inicio' => '07:00',
            'firma_inicio' => '',
            'aula' => '',
            'hora_fin' => '08:40',
            'firma_fin' => '',
            'numero_horas' => 2,
            'observaciones' => '',
        ];
    }

    private function findOrFail(int $id): array
    {
        $asistencia = Asistencia::find($id);

        if (!$asistencia) {
            http_response_code(404);
            exit(View::render('errors/404', ['title' => 'Registro no encontrado']));
        }

        return $asistencia;
    }

    private function redirect(string $path, string $message): void
    {
        $_SESSION['flash'] = $message;
        header('Location: ' . $path);
        exit;
    }

    private function flash(): ?string
    {
        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $message;
    }
}
