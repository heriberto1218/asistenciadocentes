<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Asistencia
{
    public static function all(?string $search = null): array
    {
        $pdo = Database::connection();

        if ($search) {
            $stmt = $pdo->prepare(
                "SELECT * FROM asistencias
                 WHERE docente LIKE :search OR asignatura LIKE :search OR tema LIKE :search OR fecha LIKE :search
                 ORDER BY fecha DESC, hora_inicio DESC"
            );
            $stmt->execute(['search' => '%' . $search . '%']);
            return $stmt->fetchAll();
        }

        return $pdo->query('SELECT * FROM asistencias ORDER BY fecha DESC, hora_inicio DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM asistencias WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $asistencia = $stmt->fetch();

        return $asistencia ?: null;
    }

    public static function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $stmt = Database::connection()->prepare(
            "INSERT INTO asistencias
                (docente, asignatura, dia, tema, fecha, hora_inicio, firma_inicio, aula, hora_fin, firma_fin, numero_horas, observaciones, created_at, updated_at)
             VALUES
                (:docente, :asignatura, :dia, :tema, :fecha, :hora_inicio, :firma_inicio, :aula, :hora_fin, :firma_fin, :numero_horas, :observaciones, :created_at, :updated_at)"
        );

        $stmt->execute(self::fields($data) + ['created_at' => $now, 'updated_at' => $now]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $payload = self::fields($data);
        $payload['id'] = $id;
        $payload['updated_at'] = date('Y-m-d H:i:s');

        $stmt = Database::connection()->prepare(
            "UPDATE asistencias SET
                docente = :docente,
                asignatura = :asignatura,
                dia = :dia,
                tema = :tema,
                fecha = :fecha,
                hora_inicio = :hora_inicio,
                firma_inicio = :firma_inicio,
                aula = :aula,
                hora_fin = :hora_fin,
                firma_fin = :firma_fin,
                numero_horas = :numero_horas,
                observaciones = :observaciones,
                updated_at = :updated_at
             WHERE id = :id"
        );
        $stmt->execute($payload);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM asistencias WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function totalHoras(?string $search = null): int
    {
        $pdo = Database::connection();

        if ($search) {
            $stmt = $pdo->prepare(
                "SELECT COALESCE(SUM(numero_horas), 0) AS total FROM asistencias
                 WHERE docente LIKE :search OR asignatura LIKE :search OR tema LIKE :search OR fecha LIKE :search"
            );
            $stmt->execute(['search' => '%' . $search . '%']);
            return (int) $stmt->fetchColumn();
        }

        return (int) $pdo->query('SELECT COALESCE(SUM(numero_horas), 0) FROM asistencias')->fetchColumn();
    }

    public static function totalHorasMes(string $yearMonth): int
    {
        $stmt = Database::connection()->prepare(
            "SELECT COALESCE(SUM(numero_horas), 0) FROM asistencias WHERE strftime('%Y-%m', fecha) = :year_month"
        );
        $stmt->execute(['year_month' => $yearMonth]);

        return (int) $stmt->fetchColumn();
    }

    public static function validate(array $data): array
    {
        $errors = [];
        $required = [
            'docente' => 'El docente es obligatorio.',
            'asignatura' => 'La asignatura es obligatoria.',
            'dia' => 'El dia es obligatorio.',
            'tema' => 'El tema desarrollado es obligatorio.',
            'fecha' => 'La fecha es obligatoria.',
            'hora_inicio' => 'La hora de inicio es obligatoria.',
            'aula' => 'El aula es obligatoria.',
            'hora_fin' => 'La hora de termino es obligatoria.',
            'numero_horas' => 'El numero de horas es obligatorio.',
        ];

        foreach ($required as $field => $message) {
            if (trim((string) ($data[$field] ?? '')) === '') {
                $errors[$field] = $message;
            }
        }

        if (($data['numero_horas'] ?? '') !== '' && ((int) $data['numero_horas'] < 1 || (int) $data['numero_horas'] > 12)) {
            $errors['numero_horas'] = 'El numero de horas debe estar entre 1 y 12.';
        }

        if (($data['fecha'] ?? '') !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $data['fecha'])) {
            $errors['fecha'] = 'La fecha debe tener un formato valido.';
        }

        return $errors;
    }

    private static function fields(array $data): array
    {
        return [
            'docente' => trim((string) $data['docente']),
            'asignatura' => trim((string) $data['asignatura']),
            'dia' => trim((string) $data['dia']),
            'tema' => trim((string) $data['tema']),
            'fecha' => trim((string) $data['fecha']),
            'hora_inicio' => trim((string) $data['hora_inicio']),
            'firma_inicio' => trim((string) ($data['firma_inicio'] ?? '')),
            'aula' => trim((string) $data['aula']),
            'hora_fin' => trim((string) $data['hora_fin']),
            'firma_fin' => trim((string) ($data['firma_fin'] ?? '')),
            'numero_horas' => (int) $data['numero_horas'],
            'observaciones' => trim((string) ($data['observaciones'] ?? '')),
        ];
    }
}
