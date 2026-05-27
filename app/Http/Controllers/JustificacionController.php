<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\View;
use App\Models\Justificacion;
use App\Models\Docente;
use App\Models\Notificacion;
use App\Http\Middleware\AuthMiddleware;

final class JustificacionController
{
    private const FILE_FIELD = 'archivo';

    public function create(): string
    {
        return View::render('justificaciones/create', [
            'title' => 'Justificacion de permiso',
            'active' => 'justificaciones',
            'justificacion' => $this->defaults(),
            'docentes' => Docente::all(),
            'errors' => [],
        ]);
    }

    public function store(): string
    {
        $data = $_POST;
        $errors = Justificacion::validate($data, $_FILES[self::FILE_FIELD] ?? null);

        if ($errors) {
            http_response_code(422);
            return View::render('justificaciones/create', [
                'title' => 'Justificacion de permiso',
                'active' => 'justificaciones',
                'justificacion' => $data,
                'docentes' => Docente::all(),
                'errors' => $errors,
            ]);
        }

        $data += Justificacion::storeFile($_FILES[self::FILE_FIELD] ?? null);
        $justificacionId = Justificacion::create($data);

        // Notificar al admin
        $docenteNombre = '';
        $docentes = Docente::all();
        foreach ($docentes as $doc) {
            if ((int) $doc['id'] === (int) ($data['docente_id'] ?? 0)) {
                $docenteNombre = $doc['apellidos'] . ', ' . $doc['nombres'];
                break;
            }
        }
        if (!$docenteNombre) {
            $docenteNombre = ($data['apellidos'] ?? '') . ', ' . ($data['nombres'] ?? '');
        }

        $tipoTexto = ($data['tipo'] ?? 'permiso') === 'asistencia' ? 'asistencia a clase' : 'permiso';
        Notificacion::crear(
            'Nueva justificacion registrada',
            'El docente ' . $docenteNombre . ' ha registrado una justificacion de ' . $tipoTexto . ' para la clase "' . trim((string) ($data['clase_a_dictar'] ?? '')) . '" del ' . trim((string) ($data['fecha_justificacion'] ?? '')) . '.',
            null,
            $justificacionId
        );

        $this->redirect('/justificaciones', 'Justificacion registrada correctamente.');
    }

    public function index(): string
    {
        return View::render('justificaciones/index', [
            'title' => 'Justificaciones registradas',
            'active' => 'justificaciones',
            'justificaciones' => Justificacion::all(),
            'total' => Justificacion::contar(),
        ]);
    }

    public function adminIndex(): string
    {
        AuthMiddleware::requireAdmin();
        return $this->adminJustificaciones();
    }

    public function exportExcel(): string
    {
        AuthMiddleware::requireAdmin();

        $justificaciones = Justificacion::all();
        $filename = 'justificaciones-' . date('Y-m-d') . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        ob_start();
        require dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'justificaciones' . DIRECTORY_SEPARATOR . 'export_excel.php';

        return "\xEF\xBB\xBF" . ob_get_clean();
    }

    public function downloadArchivo(string $id): string
    {
        $justificacion = Justificacion::find((int) $id);

        if (!$justificacion || empty($justificacion['archivo_path'])) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Archivo no encontrado']);
        }

        $relativePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string) $justificacion['archivo_path']);
        $baseDir = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'storage';
        $filePath = $baseDir . DIRECTORY_SEPARATOR . $relativePath;
        $realBase = realpath($baseDir);
        $realFile = realpath($filePath);

        if (!$realBase || !$realFile || !str_starts_with($realFile, $realBase) || !is_file($realFile)) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Archivo no encontrado']);
        }

        $downloadName = (string) ($justificacion['archivo_nombre'] ?: basename($realFile));
        $contentType = is_file($realFile) && function_exists('mime_content_type')
            ? (mime_content_type($realFile) ?: 'application/octet-stream')
            : (string) ($justificacion['archivo_tipo'] ?: 'application/octet-stream');

        $isDownload = ($_GET['download'] ?? '') === '1';
        $disposition = $isDownload ? 'attachment' : 'inline';

        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($realFile));
        header('Content-Disposition: ' . $disposition . '; filename="' . str_replace('"', '', $downloadName) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($realFile);

        return '';
    }

    private function defaults(): array
    {
        return [
            'docente_id' => '',
            'dni' => '',
            'nombres' => '',
            'apellidos' => '',
            'telefono' => '',
            'tipo' => 'permiso',
            'motivo' => '',
            'clase_a_dictar' => '',
            'aula' => '',
            'fecha_justificacion' => date('Y-m-d'),
        ];
    }

    private function adminJustificaciones(): string
    {
        return View::render('justificaciones/index', [
            'title' => 'Justificaciones',
            'active' => 'admin-justificaciones',
            'justificaciones' => Justificacion::all(),
            'total' => Justificacion::contar(),
        ]);
    }

    private function redirect(string $path, string $message): void
    {
        $_SESSION['flash'] = ['success' => $message];
        header('Location: ' . $path);
        exit;
    }
}
