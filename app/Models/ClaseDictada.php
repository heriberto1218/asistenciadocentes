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

    public static function allByMonth(string $period): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT c.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente
             FROM clases_dictadas c
             INNER JOIN docentes d ON d.id = c.docente_id
             WHERE DATE_FORMAT(c.fecha, '%Y-%m') = :period
             ORDER BY c.fecha DESC, c.hora_inicio DESC"
        );
        $stmt->execute(['period' => $period]);

        return $stmt->fetchAll();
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
                (docente_id, asignatura, tema, fecha, hora_inicio, hora_termino, aula, numero_horas, firma, firma_termino, observaciones,
                 justificacion_dni, justificacion_nombres, justificacion_apellidos, justificacion_telefono, justificacion_motivo,
                 justificacion_clase, justificacion_aula, justificacion_archivo_path, justificacion_archivo_nombre,
                 justificacion_archivo_tipo, created_at, updated_at)
             VALUES
                (                 :docente_id, :asignatura, :tema, :fecha, :hora_inicio, :hora_termino, :aula, :numero_horas, :firma, :firma_termino, :observaciones,
                 :justificacion_dni, :justificacion_nombres, :justificacion_apellidos, :justificacion_telefono, :justificacion_motivo,
                 :justificacion_clase, :justificacion_aula, :justificacion_archivo_path, :justificacion_archivo_nombre,
                 :justificacion_archivo_tipo, :created_at, :updated_at)"
        );

        $stmt->execute(self::fields($data) + [
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $payload = self::fields($data, false);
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
                firma_termino = :firma_termino,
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

    public static function mesesRegistrados(): array
    {
        return Database::connection()
            ->query(
                "SELECT DATE_FORMAT(fecha, '%Y-%m') AS periodo, COALESCE(SUM(numero_horas), 0) AS total_horas, COUNT(*) AS total_clases
                 FROM clases_dictadas
                 GROUP BY periodo
                 ORDER BY periodo DESC"
            )
            ->fetchAll();
    }

    public static function validate(array $data, ?int $ignoreId = null): array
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

        if (!isset($errors['docente_id']) && !isset($errors['asignatura'])) {
            $temaVal = trim((string) ($data['tema'] ?? ''));
            if ($temaVal !== '') {
                $duplicate = self::findDuplicateClass(
                    (int) $data['docente_id'],
                    (string) $data['asignatura'],
                    $temaVal,
                    (string) ($data['aula'] ?? ''),
                    $ignoreId
                );

                if ($duplicate) {
                    $errors['tema'] = 'Este tema ya fue registrado para este docente en esta asignatura.';
                    $errors['duplicate'] = 'Alerta: El tema <strong>"' . self::escape($temaVal) . '"</strong> ya se encuentra registrado para este docente en la asignatura <strong>"' . self::escape(trim((string) $data['asignatura'])) . '"</strong>.';
                }
            }
        }

        if (!isset($errors['docente_id']) && !isset($errors['fecha']) && !isset($errors['hora_inicio']) && !isset($errors['hora_termino'])) {
            if ($data['hora_inicio'] < $data['hora_termino']) {
                $overlap = self::findOverlappingClass(
                    (int) $data['docente_id'],
                    (string) $data['fecha'],
                    (string) $data['hora_inicio'],
                    (string) $data['hora_termino'],
                    $ignoreId
                );

                if ($overlap) {
                    $conflictMsg = 'Cruce de horario: Ya tiene una clase registrada de ' . substr($overlap['hora_inicio'], 0, 5) . ' a ' . substr($overlap['hora_termino'], 0, 5) . ' en "' . $overlap['asignatura'] . '".';
                    $errors['hora_inicio'] = $conflictMsg;
                    $errors['hora_termino'] = $conflictMsg;

                    if (!isset($errors['duplicate'])) {
                        $errors['duplicate'] = 'Alerta de cruce de horario: Ya se encuentra registrada la asignatura <strong>"' . self::escape($overlap['asignatura']) . '"</strong> (' . self::escape(substr($overlap['hora_inicio'], 0, 5)) . ' - ' . self::escape(substr($overlap['hora_termino'], 0, 5)) . ') para este docente en la fecha seleccionada.';
                    }
                }
            }
        }

        return $errors;
    }

    private static function findDuplicateClass(int $docenteId, string $asignatura, string $tema, string $aula = '', ?int $ignoreId = null): ?array
    {
        $sql = "SELECT id, asignatura, tema, aula FROM clases_dictadas
                WHERE docente_id = :docente_id
                  AND tema IS NOT NULL";
        $params = [
            'docente_id' => $docenteId,
        ];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $normalizedAsignatura = self::normalizeText($asignatura);
        $normalizedTema = self::normalizeText($tema);
        $normalizedAula = self::normalizeText($aula);

        foreach ($stmt->fetchAll() as $row) {
            if (
                self::normalizeText((string) $row['asignatura']) === $normalizedAsignatura
                && self::normalizeText((string) $row['tema']) === $normalizedTema
                && self::normalizeText((string) ($row['aula'] ?? '')) === $normalizedAula
            ) {
                return $row;
            }
        }

        return null;
    }

    private static function findOverlappingClass(int $docenteId, string $fecha, string $inicio, string $termino, ?int $ignoreId = null): ?array
    {
        $sql = "SELECT id, asignatura, tema, hora_inicio, hora_termino FROM clases_dictadas 
                WHERE docente_id = :docente_id 
                  AND fecha = :fecha 
                  AND (
                      (hora_inicio < :termino AND hora_termino > :inicio)
                  )";
        $params = [
            'docente_id' => $docenteId,
            'fecha' => trim($fecha),
            'inicio' => trim($inicio),
            'termino' => trim($termino),
        ];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $overlap = $stmt->fetch();

        return $overlap ?: null;
    }

    private static function normalizeText(string $value): string
    {
        return strtolower((string) preg_replace('/\s+/', ' ', trim($value)));
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    private static function fields(array $data, bool $includeJustification = true): array
    {
        $fields = [
            'docente_id' => (int) $data['docente_id'],
            'asignatura' => trim((string) $data['asignatura']),
            'tema' => trim((string) ($data['tema'] ?? '')) ?: null,
            'fecha' => trim((string) $data['fecha']),
            'hora_inicio' => trim((string) $data['hora_inicio']),
            'hora_termino' => trim((string) $data['hora_termino']),
            'aula' => trim((string) $data['aula']),
            'numero_horas' => (int) $data['numero_horas'],
            'firma' => trim((string) ($data['firma'] ?? '')) ?: null,
            'firma_termino' => trim((string) ($data['firma_termino'] ?? '')) ?: null,
            'observaciones' => trim((string) ($data['observaciones'] ?? '')) ?: null,
        ];

        if ($includeJustification) {
            $fields += [
                'justificacion_dni' => trim((string) ($data['justificacion_dni'] ?? '')) ?: null,
                'justificacion_nombres' => trim((string) ($data['justificacion_nombres'] ?? '')) ?: null,
                'justificacion_apellidos' => trim((string) ($data['justificacion_apellidos'] ?? '')) ?: null,
                'justificacion_telefono' => trim((string) ($data['justificacion_telefono'] ?? '')) ?: null,
                'justificacion_motivo' => trim((string) ($data['justificacion_motivo'] ?? '')) ?: null,
                'justificacion_clase' => trim((string) ($data['justificacion_clase'] ?? '')) ?: null,
                'justificacion_aula' => trim((string) ($data['justificacion_aula'] ?? '')) ?: null,
                'justificacion_archivo_path' => trim((string) ($data['justificacion_archivo_path'] ?? '')) ?: null,
                'justificacion_archivo_nombre' => trim((string) ($data['justificacion_archivo_nombre'] ?? '')) ?: null,
                'justificacion_archivo_tipo' => trim((string) ($data['justificacion_archivo_tipo'] ?? '')) ?: null,
            ];
        }

        return $fields;
    }
}
