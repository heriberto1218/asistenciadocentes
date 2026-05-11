<?php

namespace App\Http\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Http\Middleware\AuthMiddleware;

class AdminController
{
    private $db;

    public function __construct()
    {
        AuthMiddleware::requireAdmin();
        $this->db = Database::connection();
    }

    public function dashboard()
    {
        $totalDocentes = $this->db->query('SELECT COUNT(*) as count FROM docentes')->fetch()['count'];
        $totalClases = $this->db->query('SELECT COUNT(*) as count FROM clases_dictadas')->fetch()['count'];
        $totalHoras = $this->db->query('SELECT SUM(numero_horas) as total FROM clases_dictadas')->fetch()['total'] ?? 0;

        return View::render('admin/dashboard', [
            'title' => 'Panel de Administración',
            'totalDocentes' => $totalDocentes,
            'totalClases' => $totalClases,
            'totalHoras' => $totalHoras
        ]);
    }

    public function teacherHoursReport()
    {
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
            GROUP BY d.id, YEAR(c.fecha), MONTH(c.fecha)
            ORDER BY d.apellidos, d.nombres, YEAR(c.fecha), MONTH(c.fecha)
        ";

        $horasData = $this->db->query($query)->fetchAll(\PDO::FETCH_ASSOC);

        // Organizar datos por docente
        $docentes = [];
        $meses = [];

        foreach ($horasData as $row) {
            $docenteId = $row['id'];
            $docenteKey = $row['apellidos'] . ', ' . $row['nombres'];

            if (!isset($docentes[$docenteKey])) {
                $docentes[$docenteKey] = [
                    'id' => $docenteId,
                    'nombres' => $row['nombres'],
                    'apellidos' => $row['apellidos'],
                    'horas' => [],
                    'total' => 0
                ];
            }

            if ($row['year'] && $row['mes']) {
                $mesKey = $row['year'] . '-' . str_pad($row['mes'], 2, '0', STR_PAD_LEFT);
                $docentes[$docenteKey]['horas'][$mesKey] = $row['total_horas'];
                $docentes[$docenteKey]['total'] += $row['total_horas'];
                $meses[$mesKey] = true;
            }
        }

        ksort($meses);

        return View::render('admin/teacher-hours-report', [
            'title' => 'Reporte de Horas por Docente',
            'docentes' => $docentes,
            'meses' => array_keys($meses)
        ]);
    }
}
