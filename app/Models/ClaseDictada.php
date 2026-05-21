<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ClaseDictada
{
    public static function all(): array
    {
        return Database::connection()
            ->query(
                "SELECT c.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente
                 FROM clases_dictadas c
                 INNER JOIN docentes d ON d.id = c.docente_id
                 ORDER BY c.fecha DESC, c.hora_inicio DESC"
            )
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT c.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente
             FROM clases_dictadas c
             INNER JOIN docentes d ON d.id = c.docente_id
             WHERE c.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $clase = $stmt->fetch();

        return $clase ?: null;
    }

    public static function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $stmt = Database::connection()->prepare(
            "INSERT INTO clases_dictadas
                (docente_id, asignatura, tema, fecha, hora_inicio, hora_termino, aula, numero_horas, firma, observaciones, created_at, updated_at)
             VALUES
                (:docente_id, :asignatura, :tema, :fecha, :hora_inicio, :hora_termino, :aula, :numero_horas, :firma, :observaciones, :created_at, :updated_at)"
        );

        $stmt->execute(self::fields($data) + [
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $payload = self::fields($data);
        $payload['id'] = $id;
        $payload['updated_at'] = date('Y-m-d H:i:s');

        $stmt = Database::connection()->prepare(
            "UPDATE clases_dictadas SET
                docente_id = :docente_id,
                asignatura = :asignatura,
                tema = :tema,
                fecha = :fecha,
                hora_inicio = :hora_inicio,
                hora_termino = :hora_termino,
                aula = :aula,
                numero_horas = :numero_horas,
                firma = :firma,
                observaciones = :observaciones,
                updated_at = :updated_at
             WHERE id = :id"
        );
        $stmt->execute($payload);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM clases_dictadas WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function totalHoras(): int
    {
        return (int) Database::connection()
            ->query('SELECT COALESCE(SUM(numero_horas), 0) FROM clases_dictadas')
            ->fetchColumn();
    }

    public static function totalHorasPorMes(): array
    {
        $rows = Database::connection()
            ->query(
                "SELECT DATE_FORMAT(fecha, '%Y-%m') AS periodo, COALESCE(SUM(numero_horas), 0) AS total
                 FROM clases_dictadas
                 GROUP BY periodo
                 ORDER BY periodo DESC"
            )
            ->fetchAll();

        $totals = [];
        foreach ($rows as $row) {
            $totals[$row['periodo']] = (int) $row['total'];
        }

        return $totals;
    }

    public static function validate(array $data): array
    {
        $errors = [];
        $required = [
            'docente_id' => 'Selecciona un docente.',
            'asignatura' => 'La asignatura es obligatoria.',
            'fecha' => 'La fecha es obligatoria.',
            'hora_inicio' => 'La hora de inicio es obligatoria.',
            'hora_termino' => 'La hora de termino es obligatoria.',
            'aula' => 'El aula es obligatoria.',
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

        if (($data['hora_inicio'] ?? '') !== '' && ($data['hora_termino'] ?? '') !== '' && $data['hora_inicio'] >= $data['hora_termino']) {
            $errors['hora_termino'] = 'La hora de termino debe ser mayor que la hora de inicio.';
        }

        return $errors;
    }

    private static function fields(array $data): array
    {
        return [
            'docente_id' => (int) $data['docente_id'],
            'asignatura' => trim((string) $data['asignatura']),
            'tema' => trim((string) ($data['tema'] ?? '')) ?: null,
            'fecha' => trim((string) $data['fecha']),
            'hora_inicio' => trim((string) $data['hora_inicio']),
            'hora_termino' => trim((string) $data['hora_termino']),
            'aula' => trim((string) $data['aula']),
            'numero_horas' => (int) $data['numero_horas'],
            'firma' => trim((string) ($data['firma'] ?? '')) ?: null,
            'observaciones' => trim((string) ($data['observaciones'] ?? '')) ?: null,
        ];
    }
}
