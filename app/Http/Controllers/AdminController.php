<?php

namespace App\Http\Controllers;

use App\Core\Database;
use App\Core\Settings;
use App\Core\View;
use App\Http\Middleware\AuthMiddleware;
use App\Models\ClaseDictada;
use App\Models\Docente;
use App\Models\Notificacion;

class AdminController
{
    private $db;

    public function __construct()
    {
        AuthMiddleware::requireAdmin();
        $this->db = Database::connection();
    }

    /* ─────────── DASHBOARD ─────────── */

    public function dashboard()
    {
        $totalDocentes = $this->db->query('SELECT COUNT(*) as count FROM docentes')->fetch()['count'];
        $totalClases   = $this->db->query('SELECT COUNT(*) as count FROM clases_dictadas')->fetch()['count'];
        $totalHoras    = $this->db->query('SELECT SUM(numero_horas) as total FROM clases_dictadas')->fetch()['total'] ?? 0;

        // Horas del mes actual
        $mesActual = date('Y-m');
        $stmtMes   = $this->db->prepare(
            "SELECT COALESCE(SUM(numero_horas), 0) as total FROM clases_dictadas WHERE DATE_FORMAT(fecha, '%Y-%m') = ?"
        );
        $stmtMes->execute([$mesActual]);
        $horasMesActual = (int) $stmtMes->fetch()['total'];

        // Top 5 docentes por horas
        $topDocentes = $this->db->query(
            "SELECT d.id, d.nombres, d.apellidos, d.especialidad,
                    COALESCE(SUM(c.numero_horas), 0) as total_horas,
                    COUNT(c.id) as total_clases
             FROM docentes d
             LEFT JOIN clases_dictadas c ON d.id = c.docente_id
             GROUP BY d.id, d.nombres, d.apellidos, d.especialidad
             ORDER BY total_horas DESC
             LIMIT 5"
        )->fetchAll(\PDO::FETCH_ASSOC);

        // Últimas 5 clases registradas
        $ultimasClases = $this->db->query(
            "SELECT c.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente
             FROM clases_dictadas c
             INNER JOIN docentes d ON d.id = c.docente_id
             ORDER BY c.created_at DESC
             LIMIT 5"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $notificaciones = Notificacion::noLeidas();
        $totalNotificaciones = count($notificaciones);

        return View::render('admin/dashboard', [
            'title'               => 'Panel de Administración',
            'totalDocentes'       => $totalDocentes,
            'totalClases'         => $totalClases,
            'totalHoras'          => $totalHoras,
            'horasMesActual'      => $horasMesActual,
            'mesActual'           => $mesActual,
            'topDocentes'         => $topDocentes,
            'ultimasClases'       => $ultimasClases,
            'notificaciones'      => $notificaciones,
            'totalNotificaciones' => $totalNotificaciones,
            'workingHoursEnabled' => Settings::isWorkingHoursEnabled(),
            'workingHoursStart'   => Settings::get('working_hours_start', '13:00'),
            'workingHoursEnd'     => Settings::get('working_hours_end', '23:59'),
        ]);
    }

    /* ─────────── REPORTE HORAS POR DOCENTE ─────────── */

    public function teacherHoursReport()
    {
        $search = trim((string) ($_GET['search'] ?? ''));

        $where = '';
        $params = [];
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where = 'WHERE (d.nombres LIKE :q OR d.apellidos LIKE :q2 OR CONCAT(d.apellidos, \', \', d.nombres) LIKE :q3) ';
            $params = ['q' => $like, 'q2' => $like, 'q3' => $like];
        }

        $query = "
            SELECT
                d.id,
                d.nombres,
                d.apellidos,
                MONTH(c.fecha) as mes,
                YEAR(c.fecha) as year,
                SUM(c.numero_horas) as total_horas
            FROM docentes d
            LEFT JOIN clases_dictadas c ON d.id = c.docente_id
            {$where}
            GROUP BY d.id, d.nombres, d.apellidos, YEAR(c.fecha), MONTH(c.fecha)
            ORDER BY d.apellidos, d.nombres, YEAR(c.fecha), MONTH(c.fecha)
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $horasData = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $docentes = [];
        $meses    = [];

        foreach ($horasData as $row) {
            $docenteId  = $row['id'];
            $docenteKey = $row['apellidos'] . ', ' . $row['nombres'];

            if (!isset($docentes[$docenteKey])) {
                $docentes[$docenteKey] = [
                    'id'        => $docenteId,
                    'nombres'   => $row['nombres'],
                    'apellidos' => $row['apellidos'],
                    'horas'     => [],
                    'total'     => 0,
                ];
            }

            if ($row['year'] && $row['mes']) {
                $mesKey = $row['year'] . '-' . str_pad($row['mes'], 2, '0', STR_PAD_LEFT);
                $docentes[$docenteKey]['horas'][$mesKey] = $row['total_horas'];
                $docentes[$docenteKey]['total']         += $row['total_horas'];
                $meses[$mesKey]                          = true;
            }
        }

        ksort($meses);

        return View::render('admin/teacher-hours-report', [
            'title'    => 'Reporte de Horas por Docente',
            'docentes' => $docentes,
            'meses'    => array_keys($meses),
            'search'   => $search,
        ]);
    }

    private function validPeriod(string $period): ?string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period) === 1 ? $period : null;
    }

    /* ADMINISTRAR HORAS DICTADAS */

    public function manageHours()
    {
        return $this->renderHoursManagement($this->hourDefaults());
    }

    public function storeHours()
    {
        $data = $_POST;
        $errors = ClaseDictada::validate($data);

        if ($errors) {
            http_response_code(422);
            return $this->renderHoursManagement($data, $errors);
        }

        ClaseDictada::create($data);
        $this->redirect('/admin/horas-dictadas', 'Horas dictadas registradas correctamente.');
    }

    public function editHours(string $id)
    {
        $clase = ClaseDictada::find((int) $id);

        if (!$clase) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Registro no encontrado']);
        }

        return $this->renderHoursManagement($clase, [], (int) $id);
    }

    public function updateHours(string $id)
    {
        $claseId = (int) $id;
        $data = $_POST;
        $errors = ClaseDictada::validate($data, $claseId);

        if ($errors) {
            http_response_code(422);
            return $this->renderHoursManagement($data, $errors, $claseId);
        }

        ClaseDictada::update($claseId, $data);
        $this->redirect('/admin/horas-dictadas', 'Horas dictadas actualizadas correctamente.');
    }

    public function destroyHours(string $id)
    {
        ClaseDictada::delete((int) $id);
        $this->redirect('/admin/horas-dictadas', 'Registro eliminado correctamente.');
    }

    public function downloadJustification(string $id)
    {
        $clase = ClaseDictada::find((int) $id);

        if (!$clase || empty($clase['justificacion_archivo_path'])) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Justificacion no encontrada']);
        }

        $relativePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string) $clase['justificacion_archivo_path']);
        $baseDir = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'storage';
        $filePath = $baseDir . DIRECTORY_SEPARATOR . $relativePath;
        $realBase = realpath($baseDir);
        $realFile = realpath($filePath);

        if (!$realBase || !$realFile || !str_starts_with($realFile, $realBase) || !is_file($realFile)) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Archivo no encontrado']);
        }

        $downloadName = (string) ($clase['justificacion_archivo_nombre'] ?: basename($realFile));
        $contentType = is_file($realFile) && function_exists('mime_content_type')
            ? (mime_content_type($realFile) ?: 'application/octet-stream')
            : (string) ($clase['justificacion_archivo_tipo'] ?: 'application/octet-stream');

        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($realFile));
        header('Content-Disposition: inline; filename="' . str_replace('"', '', $downloadName) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($realFile);

        return '';
    }

    /* ─────────── DETALLE INDIVIDUAL DE DOCENTE ─────────── */

    public function teacherDetail(string $id)
    {
        $docenteId = (int) $id;

        // Datos del docente
        $stmt = $this->db->prepare('SELECT * FROM docentes WHERE id = ?');
        $stmt->execute([$docenteId]);
        $docente = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$docente) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Docente no encontrado']);
        }

        $selectedMonth = $this->validPeriod((string) ($_GET['mes'] ?? ''));

        // Clases del docente (filtradas por mes si aplica)
        $whereMes = '';
        $params = ['docente_id' => $docenteId];
        if ($selectedMonth) {
            $whereMes = 'AND DATE_FORMAT(fecha, \'%Y-%m\') = :mes ';
            $params['mes'] = $selectedMonth;
        }
        $stmtClases = $this->db->prepare(
            "SELECT * FROM clases_dictadas WHERE docente_id = :docente_id {$whereMes} ORDER BY fecha DESC, hora_inicio DESC"
        );
        $stmtClases->execute($params);
        $clases = $stmtClases->fetchAll(\PDO::FETCH_ASSOC);

        // Horas por mes
        $stmtHorasMes = $this->db->prepare(
            "SELECT DATE_FORMAT(fecha, '%Y-%m') as periodo, SUM(numero_horas) as total
             FROM clases_dictadas WHERE docente_id = ?
             GROUP BY periodo ORDER BY periodo DESC"
        );
        $stmtHorasMes->execute([$docenteId]);
        $horasPorMes = $stmtHorasMes->fetchAll(\PDO::FETCH_ASSOC);

        // Totales
        $totalParams = ['docente_id' => $docenteId];
        $totalWhere = '';
        if ($selectedMonth) {
            $totalWhere = 'AND DATE_FORMAT(fecha, \'%Y-%m\') = :mes ';
            $totalParams['mes'] = $selectedMonth;
        }
        $stmtTotal = $this->db->prepare("SELECT COALESCE(SUM(numero_horas), 0) as total, COUNT(*) as total_clases FROM clases_dictadas WHERE docente_id = :docente_id {$totalWhere}");
        $stmtTotal->execute($totalParams);
        $totales = $stmtTotal->fetch(\PDO::FETCH_ASSOC);

        // Todos los meses del docente para el filtro
        $allMeses = $this->db->prepare(
            "SELECT DISTINCT DATE_FORMAT(fecha, '%Y-%m') as periodo
             FROM clases_dictadas WHERE docente_id = ?
             ORDER BY periodo DESC"
        );
        $allMeses->execute([$docenteId]);
        $allMeses = $allMeses->fetchAll(\PDO::FETCH_COLUMN);

        return View::render('admin/teacher-detail', [
            'title'         => 'Detalle: ' . $docente['apellidos'] . ', ' . $docente['nombres'],
            'docente'       => $docente,
            'clases'        => $clases,
            'horasPorMes'   => $horasPorMes,
            'totalHoras'    => (int) $totales['total'],
            'totalClases'   => (int) $totales['total_clases'],
            'allMeses'      => $allMeses,
            'selectedMonth' => $selectedMonth,
        ]);
    }

    /* ─────────── EXPORTAR EXCEL: REPORTE HORAS POR DOCENTE ─────────── */

    public function exportTeacherHoursExcel()
    {
        $query = "
            SELECT
                d.id, d.nombres, d.apellidos,
                MONTH(c.fecha) as mes,
                YEAR(c.fecha) as year,
                SUM(c.numero_horas) as total_horas
            FROM docentes d
            LEFT JOIN clases_dictadas c ON d.id = c.docente_id
            GROUP BY d.id, d.nombres, d.apellidos, YEAR(c.fecha), MONTH(c.fecha)
            ORDER BY d.apellidos, d.nombres, YEAR(c.fecha), MONTH(c.fecha)
        ";

        $horasData = $this->db->query($query)->fetchAll(\PDO::FETCH_ASSOC);

        $docentes = [];
        $meses    = [];

        foreach ($horasData as $row) {
            $docenteKey = $row['apellidos'] . ', ' . $row['nombres'];

            if (!isset($docentes[$docenteKey])) {
                $docentes[$docenteKey] = ['horas' => [], 'total' => 0];
            }

            if ($row['year'] && $row['mes']) {
                $mesKey = $row['year'] . '-' . str_pad($row['mes'], 2, '0', STR_PAD_LEFT);
                $docentes[$docenteKey]['horas'][$mesKey] = $row['total_horas'];
                $docentes[$docenteKey]['total']         += $row['total_horas'];
                $meses[$mesKey]                          = true;
            }
        }

        ksort($meses);
        $meses = array_keys($meses);

        $filename = 'reporte-horas-docentes-' . date('Y-m-d') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        ob_start();
        require dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'export-teacher-hours.php';

        return "\xEF\xBB\xBF" . ob_get_clean();
    }

    /* ─────────── EXPORTAR EXCEL: DETALLE DE UN DOCENTE ─────────── */

    public function exportTeacherDetailExcel(string $id)
    {
        $docenteId = (int) $id;

        $stmt = $this->db->prepare('SELECT * FROM docentes WHERE id = ?');
        $stmt->execute([$docenteId]);
        $docente = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$docente) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Docente no encontrado']);
        }

        $selectedMonth = $this->validPeriod((string) ($_GET['mes'] ?? ''));
        $whereMes = '';
        $params = ['docente_id' => $docenteId];
        if ($selectedMonth) {
            $whereMes = 'AND DATE_FORMAT(fecha, \'%Y-%m\') = :mes ';
            $params['mes'] = $selectedMonth;
        }

        $stmtClases = $this->db->prepare(
            "SELECT * FROM clases_dictadas WHERE docente_id = :docente_id {$whereMes} ORDER BY fecha DESC, hora_inicio DESC"
        );
        $stmtClases->execute($params);
        $clases = $stmtClases->fetchAll(\PDO::FETCH_ASSOC);

        $totalParams = ['docente_id' => $docenteId];
        $totalWhere = '';
        if ($selectedMonth) {
            $totalWhere = 'AND DATE_FORMAT(fecha, \'%Y-%m\') = :mes ';
            $totalParams['mes'] = $selectedMonth;
        }
        $stmtTotal = $this->db->prepare("SELECT COALESCE(SUM(numero_horas), 0) as total FROM clases_dictadas WHERE docente_id = :docente_id {$totalWhere}");
        $stmtTotal->execute($totalParams);
        $totalHoras = (int) $stmtTotal->fetch()['total'];

        $suffix = $selectedMonth ? '-' . $selectedMonth : '';
        $filename = 'detalle-' . preg_replace('/[^a-zA-Z0-9]/', '-', strtolower($docente['apellidos'] . '-' . $docente['nombres'])) . $suffix . '-' . date('Y-m-d') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        ob_start();
        require dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'export-teacher-detail.php';

        return "\xEF\xBB\xBF" . ob_get_clean();
    }

    /* ─────────── NOTIFICACIONES ─────────── */

    public function markNotificationRead(string $id)
    {
        Notificacion::marcarLeida((int) $id);
        header('Content-Type: application/json');
        return json_encode(['ok' => true]);
    }

    public function toggleWorkingHours(): void
    {
        $enabled = Settings::isWorkingHoursEnabled();
        $start = Settings::get('working_hours_start', '13:00');
        $end = Settings::get('working_hours_end', '23:59');
        Settings::set('working_hours_enabled', $enabled ? '0' : '1');
        $this->redirect('/admin/dashboard', $enabled ? 'Horario laborable desactivado.' : "Horario laborable activado ({$start} - {$end}).");
    }

    public function updateWorkingHours(): void
    {
        $start = trim((string) ($_POST['working_hours_start'] ?? '13:00'));
        $end = trim((string) ($_POST['working_hours_end'] ?? '23:59'));

        if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $start)) {
            $start = '13:00';
        }
        if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $end)) {
            $end = '23:59';
        }

        Settings::set('working_hours_start', $start);
        Settings::set('working_hours_end', $end);
        $this->redirect('/admin/dashboard', "Horario laborable actualizado: {$start} - {$end}.");
    }

    public function markAllNotificationsRead()
    {
        Notificacion::marcarTodasLeidas();
        $referer = $_SERVER['HTTP_REFERER'] ?? '/admin/dashboard';
        $this->redirect($referer, 'Todas las notificaciones han sido marcadas como leídas.');
    }

    private function renderHoursManagement(array $clase, array $errors = [], ?int $editingId = null)
    {
        return View::render('admin/hours-management', [
            'title' => $editingId ? 'Editar horas dictadas' : 'Administrar horas dictadas',
            'active' => 'admin-hours',
            'clase' => $clase,
            'docentes' => Docente::all(),
            'clases' => ClaseDictada::all(),
            'errors' => $errors,
            'editingId' => $editingId,
            'totalNotificaciones' => Notificacion::contarNoLeidas(),
        ]);
    }

    private function hourDefaults(): array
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

}
