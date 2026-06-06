<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Http\Middleware\AuthMiddleware;
use App\Models\ClaseDictada;

final class DocentePanelController
{
    private $db;

    public function __construct()
    {
        AuthMiddleware::requireDocente();
        $this->db = Database::connection();
    }

    public function dashboard(): string
    {
        $docenteId = AuthMiddleware::getDocenteId();

        $stmtTotal = $this->db->prepare(
            "SELECT COUNT(*) as total_clases, COALESCE(SUM(numero_horas), 0) as total_horas
             FROM clases_dictadas WHERE docente_id = ?"
        );
        $stmtTotal->execute([$docenteId]);
        $totales = $stmtTotal->fetch(\PDO::FETCH_ASSOC);

        $stmtMes = $this->db->prepare(
            "SELECT COALESCE(SUM(numero_horas), 0) as total
             FROM clases_dictadas WHERE docente_id = ? AND DATE_FORMAT(fecha, '%Y-%m') = ?"
        );
        $stmtMes->execute([$docenteId, date('Y-m')]);
        $horasMes = (int) $stmtMes->fetch()['total'];

        $stmtAsig = $this->db->prepare(
            "SELECT COUNT(DISTINCT asignatura) as total FROM clases_dictadas WHERE docente_id = ?"
        );
        $stmtAsig->execute([$docenteId]);
        $totalAsignaturas = (int) $stmtAsig->fetch()['total'];

        $stmtClases = $this->db->prepare(
            "SELECT c.* FROM clases_dictadas c
             WHERE c.docente_id = ?
             ORDER BY c.fecha DESC, c.hora_inicio DESC
             LIMIT 10"
        );
        $stmtClases->execute([$docenteId]);
        $ultimasClases = $stmtClases->fetchAll(\PDO::FETCH_ASSOC);

        $stmtHorasMes = $this->db->prepare(
            "SELECT DATE_FORMAT(fecha, '%Y-%m') as periodo, SUM(numero_horas) as total
             FROM clases_dictadas WHERE docente_id = ?
             GROUP BY periodo ORDER BY periodo DESC LIMIT 6"
        );
        $stmtHorasMes->execute([$docenteId]);
        $horasPorMes = $stmtHorasMes->fetchAll(\PDO::FETCH_ASSOC);
        $horasPorMes = array_reverse($horasPorMes);

        return View::render('docente/dashboard', [
            'title' => 'Panel del Docente',
            'totalClases' => (int) $totales['total_clases'],
            'totalHoras' => (int) $totales['total_horas'],
            'horasMes' => $horasMes,
            'totalAsignaturas' => $totalAsignaturas,
            'ultimasClases' => $ultimasClases,
            'horasPorMes' => $horasPorMes,
        ]);
    }

    public function misClases(): string
    {
        $docenteId = AuthMiddleware::getDocenteId();

        $periodo = $_GET['periodo'] ?? '';
        if ($periodo && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periodo)) {
            $periodo = '';
        }

        $query = "SELECT c.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente_nombre
                  FROM clases_dictadas c
                  INNER JOIN docentes d ON d.id = c.docente_id
                  WHERE c.docente_id = ?";

        $params = [$docenteId];

        if ($periodo) {
            $query .= " AND DATE_FORMAT(c.fecha, '%Y-%m') = ?";
            $params[] = $periodo;
        }

        $query .= " ORDER BY c.fecha DESC, c.hora_inicio DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $clases = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmtMeses = $this->db->prepare(
            "SELECT DISTINCT DATE_FORMAT(fecha, '%Y-%m') as periodo
             FROM clases_dictadas WHERE docente_id = ?
             ORDER BY periodo DESC"
        );
        $stmtMeses->execute([$docenteId]);
        $mesesDisponibles = $stmtMeses->fetchAll(\PDO::FETCH_ASSOC);

        $totalHorasPeriodo = 0;
        foreach ($clases as $c) {
            $totalHorasPeriodo += (int) $c['numero_horas'];
        }

        return View::render('docente/mis-clases', [
            'title' => 'Mis Clases',
            'clases' => $clases,
            'periodo' => $periodo,
            'mesesDisponibles' => $mesesDisponibles,
            'totalHorasPeriodo' => $totalHorasPeriodo,
        ]);
    }

    public function detalleClase(string $id): string
    {
        $docenteId = AuthMiddleware::getDocenteId();

        $stmt = $this->db->prepare(
            "SELECT c.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente_nombre
             FROM clases_dictadas c
             INNER JOIN docentes d ON d.id = c.docente_id
             WHERE c.id = ? AND c.docente_id = ?"
        );
        $stmt->execute([(int) $id, $docenteId]);
        $clase = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$clase) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Clase no encontrada']);
        }

        return View::render('docente/detalle-clase', [
            'title' => 'Detalle de Clase',
            'clase' => $clase,
        ]);
    }

    public function editClase(string $id): string
    {
        $docenteId = AuthMiddleware::getDocenteId();

        $stmt = $this->db->prepare(
            "SELECT * FROM clases_dictadas WHERE id = ? AND docente_id = ?"
        );
        $stmt->execute([(int) $id, $docenteId]);
        $clase = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$clase) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Clase no encontrada']);
        }

        $nombres = $_SESSION['user']['docente_nombres'] ?? '';
        $apellidos = $_SESSION['user']['docente_apellidos'] ?? '';

        return View::render('docente/editar-clase', [
            'title' => 'Editar Clase',
            'clase' => $clase,
            'docenteNombres' => $nombres,
            'docenteApellidos' => $apellidos,
            'errors' => $_SESSION['flash']['errors'] ?? [],
        ]);
    }

    public function updateClase(string $id): void
    {
        $docenteId = AuthMiddleware::getDocenteId();

        $stmt = $this->db->prepare(
            "SELECT * FROM clases_dictadas WHERE id = ? AND docente_id = ?"
        );
        $stmt->execute([(int) $id, $docenteId]);
        $clase = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$clase) {
            http_response_code(404);
            $_SESSION['flash']['error'] = 'Clase no encontrada';
            header('Location: /docente/mis-clases');
            exit;
        }

        $data = $_POST;
        $errors = ClaseDictada::validate($data);

        if ($errors) {
            $_SESSION['flash']['errors'] = $errors;
            $_SESSION['flash']['error'] = 'Corrige los errores del formulario';
            header('Location: /docente/clases/' . (int) $id . '/editar');
            exit;
        }

        ClaseDictada::update((int) $id, $data);
        $_SESSION['flash']['success'] = 'Clase actualizada correctamente';
        header('Location: /docente/mis-clases');
        exit;
    }

    public function destroyClase(string $id): void
    {
        $docenteId = AuthMiddleware::getDocenteId();

        $stmt = $this->db->prepare(
            "SELECT id FROM clases_dictadas WHERE id = ? AND docente_id = ?"
        );
        $stmt->execute([(int) $id, $docenteId]);

        if (!$stmt->fetch()) {
            http_response_code(404);
            $_SESSION['flash']['error'] = 'Clase no encontrada';
            header('Location: /docente/mis-clases');
            exit;
        }

        ClaseDictada::delete((int) $id);
        $_SESSION['flash']['success'] = 'Clase eliminada correctamente';
        header('Location: /docente/mis-clases');
        exit;
    }

    public function miPerfil(): string
    {
        $docenteId = AuthMiddleware::getDocenteId();

        $stmt = $this->db->prepare('SELECT * FROM docentes WHERE id = ?');
        $stmt->execute([$docenteId]);
        $docente = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$docente) {
            http_response_code(404);
            return View::render('errors/404', ['title' => 'Docente no encontrado']);
        }

        $stmtClases = $this->db->prepare(
            "SELECT COUNT(*) as total_clases, COALESCE(SUM(numero_horas), 0) as total_horas,
                    COUNT(DISTINCT asignatura) as total_asignaturas
             FROM clases_dictadas WHERE docente_id = ?"
        );
        $stmtClases->execute([$docenteId]);
        $stats = $stmtClases->fetch(\PDO::FETCH_ASSOC);

        return View::render('docente/mi-perfil', [
            'title' => 'Mi Perfil',
            'docente' => $docente,
            'totalClases' => (int) $stats['total_clases'],
            'totalHoras' => (int) $stats['total_horas'],
            'totalAsignaturas' => (int) $stats['total_asignaturas'],
        ]);
    }
}
