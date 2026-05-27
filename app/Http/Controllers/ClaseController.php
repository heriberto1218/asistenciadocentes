<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\View;
use App\Models\ClaseDictada;
use App\Models\Docente;
use App\Http\Middleware\AuthMiddleware;

final class ClaseController
{
    public function index(): string
    {
        return View::render('clases/index', [
            'title' => 'Clases dictadas',
            'active' => 'registros',
            'clases' => ClaseDictada::all(),
            'totalHoras' => ClaseDictada::totalHoras(),
            'totalesPorMes' => ClaseDictada::totalHorasPorMes(),
            'mesesRegistrados' => ClaseDictada::mesesRegistrados(),
        ]);
    }

    public function create(): string
    {
        return View::render('clases/create', [
            'title' => 'Registrar clase dictada',
            'active' => 'clases',
            'clase' => $this->defaults(),
            'docentes' => Docente::all(),
            'errors' => [],
        ]);
    }

    public function exportExcel(): string
    {
        AuthMiddleware::requireAdmin();

        $period = $this->validPeriod((string) ($_GET['mes'] ?? ''));
        $clases = $period ? ClaseDictada::allByMonth($period) : ClaseDictada::all();
        $totalesPorMes = ClaseDictada::totalHorasPorMes();
        $exportPeriod = $period;
        $filename = $period
            ? 'registro-clases-' . $period . '.xls'
            : 'registro-clases-' . date('Y-m-d') . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        ob_start();
        require dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'clases' . DIRECTORY_SEPARATOR . 'export_excel.php';

        return "\xEF\xBB\xBF" . ob_get_clean();
    }

    public function store(): string
    {
        $data = $_POST;
        $errors = ClaseDictada::validate($data);

        if ($errors) {
            http_response_code(422);
            return View::render('clases/create', [
                'title' => 'Registrar clase dictada',
                'active' => 'clases',
                'clase' => $data,
                'docentes' => Docente::all(),
                'errors' => $errors,
            ]);
        }

        $claseId = ClaseDictada::create($data);

        $this->redirect('/clases', 'Clase registrada correctamente.');
    }

    private function defaults(): array
    {
        return [
            'docente_id' => '',
            'asignatura' => '',
            'tema' => '',
            'fecha' => date('Y-m-d'),
            'hora_inicio' => date('H:i'),
            'hora_termino' => '',
            'aula' => '',
            'numero_horas' => '',
            'firma' => '',
            'observaciones' => '',
        ];
    }

    private function redirect(string $path, string $message): void
    {
        $_SESSION['flash'] = ['success' => $message];
        header('Location: ' . $path);
        exit;
    }

    private function validPeriod(string $period): ?string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period) === 1 ? $period : null;
    }

}
