<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Notificacion
{
    public static function crear(string $titulo, string $mensaje, ?int $claseId = null, ?int $justificacionId = null, string $tipo = 'justificacion'): int
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO notificaciones (tipo, titulo, mensaje, clase_id, justificacion_id, leida, created_at)
             VALUES (:tipo, :titulo, :mensaje, :clase_id, :justificacion_id, 0, :created_at)"
        );

        $stmt->execute([
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'clase_id' => $claseId,
            'justificacion_id' => $justificacionId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function noLeidas(): array
    {
        return Database::connection()
            ->query(
                "SELECT n.*,
                        COALESCE(c.asignatura, j.clase_a_dictar) AS asignatura,
                        COALESCE(c.fecha, j.fecha_justificacion) AS fecha,
                        COALESCE(CONCAT(dc.apellidos, ', ', dc.nombres),
                                 CONCAT(dj.apellidos, ', ', dj.nombres)) AS docente,
                        COALESCE(c.justificacion_dni, j.dni) AS justificacion_dni,
                        COALESCE(c.justificacion_nombres, j.nombres) AS justificacion_nombres,
                        COALESCE(c.justificacion_apellidos, j.apellidos) AS justificacion_apellidos,
                        COALESCE(c.justificacion_telefono, j.telefono) AS justificacion_telefono,
                        COALESCE(c.justificacion_motivo, j.motivo) AS justificacion_motivo,
                        COALESCE(c.justificacion_clase, j.clase_a_dictar) AS justificacion_clase,
                        COALESCE(c.justificacion_aula, j.aula) AS justificacion_aula,
                        COALESCE(c.justificacion_archivo_path, j.archivo_path) AS justificacion_archivo_path,
                        COALESCE(c.justificacion_archivo_nombre, j.archivo_nombre) AS justificacion_archivo_nombre,
                        COALESCE(c.justificacion_archivo_tipo, j.archivo_tipo) AS justificacion_archivo_tipo
                 FROM notificaciones n
                 LEFT JOIN clases_dictadas c ON c.id = n.clase_id
                 LEFT JOIN docentes dc ON c.docente_id = dc.id
                 LEFT JOIN justificaciones j ON j.id = n.justificacion_id
                 LEFT JOIN docentes dj ON j.docente_id = dj.id
                 WHERE n.leida = 0
                 ORDER BY n.created_at DESC
                 LIMIT 50"
            )
            ->fetchAll();
    }

    public static function contarNoLeidas(): int
    {
        return (int) Database::connection()
            ->query('SELECT COUNT(*) FROM notificaciones WHERE leida = 0')
            ->fetchColumn();
    }

    public static function marcarLeida(int $id): void
    {
        $stmt = Database::connection()->prepare('UPDATE notificaciones SET leida = 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function marcarTodasLeidas(): void
    {
        Database::connection()->exec('UPDATE notificaciones SET leida = 1 WHERE leida = 0');
    }

    public static function recientes(int $limite = 20): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT n.*,
                    COALESCE(c.asignatura, j.clase_a_dictar) AS asignatura,
                    COALESCE(c.fecha, j.fecha_justificacion) AS fecha,
                    COALESCE(CONCAT(dc.apellidos, ', ', dc.nombres),
                             CONCAT(dj.apellidos, ', ', dj.nombres)) AS docente,
                    COALESCE(c.justificacion_dni, j.dni) AS justificacion_dni,
                    COALESCE(c.justificacion_nombres, j.nombres) AS justificacion_nombres,
                    COALESCE(c.justificacion_apellidos, j.apellidos) AS justificacion_apellidos,
                    COALESCE(c.justificacion_telefono, j.telefono) AS justificacion_telefono,
                    COALESCE(c.justificacion_motivo, j.motivo) AS justificacion_motivo,
                    COALESCE(c.justificacion_clase, j.clase_a_dictar) AS justificacion_clase,
                    COALESCE(c.justificacion_aula, j.aula) AS justificacion_aula,
                    COALESCE(c.justificacion_archivo_path, j.archivo_path) AS justificacion_archivo_path,
                    COALESCE(c.justificacion_archivo_nombre, j.archivo_nombre) AS justificacion_archivo_nombre,
                    COALESCE(c.justificacion_archivo_tipo, j.archivo_tipo) AS justificacion_archivo_tipo
             FROM notificaciones n
             LEFT JOIN clases_dictadas c ON c.id = n.clase_id
             LEFT JOIN docentes dc ON c.docente_id = dc.id
             LEFT JOIN justificaciones j ON j.id = n.justificacion_id
             LEFT JOIN docentes dj ON j.docente_id = dj.id
             ORDER BY n.created_at DESC
             LIMIT :limite"
        );
        $stmt->bindValue('limite', $limite, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
