<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\View;
use App\Models\Docente;
use App\Http\Middleware\AuthMiddleware;

final class DocenteController
{
    public function index(): string
    {
        return View::render('docentes/index', [
            'title' => 'Docentes',
            'active' => 'docentes',
            'docentes' => Docente::all(),
            'flash' => $this->flash(),
        ]);
    }

    public function create(): string
    {
        return View::render('docentes/create', [
            'title' => 'Registrar docente',
            'active' => 'docentes',
            'docente' => [],
            'errors' => [],
            'action' => '/docentes',
            'method' => 'POST',
            'heading' => 'Registrar docente',
            'description' => 'Guarda la informacion del docente antes de registrar sus horas de clase.',
            'buttonText' => 'Guardar docente',
        ]);
    }

    public function store(): string
    {
        $data = $_POST;
        $errors = Docente::validate($data);

        if ($errors) {
            http_response_code(422);
            return View::render('docentes/create', [
                'title' => 'Registrar docente',
                'active' => 'docentes',
                'docente' => $data,
                'errors' => $errors,
                'action' => '/docentes',
                'method' => 'POST',
                'heading' => 'Registrar docente',
                'description' => 'Guarda la informacion del docente antes de registrar sus horas de clase.',
                'buttonText' => 'Guardar docente',
            ]);
        }

        Docente::create($data);
        $this->redirect('/docentes', 'Docente registrado correctamente.');
    }

    public function edit(string $id): string
    {
        AuthMiddleware::requireAdmin();
        return View::render('docentes/create', [
            'title' => 'Modificar docente',
            'active' => 'docentes',
            'docente' => $this->findOrFail((int) $id),
            'errors' => [],
            'action' => '/docentes/' . $id,
            'method' => 'PUT',
            'heading' => 'Modificar docente',
            'description' => 'Edita la informacion del docente y guarda los cambios.',
            'buttonText' => 'Actualizar docente',
        ]);
    }

    public function update(string $id): string
    {
        AuthMiddleware::requireAdmin();
        $docenteId = (int) $id;
        $data = $_POST;
        $errors = Docente::validate($data, $docenteId);

        if ($errors) {
            http_response_code(422);
            return View::render('docentes/create', [
                'title' => 'Modificar docente',
                'active' => 'docentes',
                'docente' => $data + ['id' => $docenteId],
                'errors' => $errors,
                'action' => '/docentes/' . $id,
                'method' => 'PUT',
                'heading' => 'Modificar docente',
                'description' => 'Edita la informacion del docente y guarda los cambios.',
                'buttonText' => 'Actualizar docente',
            ]);
        }

        Docente::update($docenteId, $data);
        $this->redirect('/docentes', 'Docente actualizado correctamente.');
    }

    public function destroy(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Docente::delete((int) $id);
        $this->redirect('/docentes', 'Docente eliminado correctamente.');
    }

    private function findOrFail(int $id): array
    {
        $docente = Docente::find($id);

        if (!$docente) {
            http_response_code(404);
            exit(View::render('errors/404', ['title' => 'Docente no encontrado']));
        }

        return $docente;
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

        if (is_array($message)) {
            return $message['success'] ?? $message['error'] ?? null;
        }

        return $message;
    }
}
