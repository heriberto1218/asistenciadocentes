<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Docente
{
    public static function all(): array
    {
        return Database::connection()
            ->query("SELECT * FROM docentes ORDER BY apellidos ASC, nombres ASC")
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM docentes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $docente = $stmt->fetch();

        return $docente ?: null;
    }

    public static function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $stmt = Database::connection()->prepare(
            "INSERT INTO docentes (nombres, apellidos, dni, correo, telefono, especialidad, created_at, updated_at)
             VALUES (:nombres, :apellidos, :dni, :correo, :telefono, :especialidad, :created_at, :updated_at)"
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
            "UPDATE docentes SET
                nombres = :nombres,
                apellidos = :apellidos,
                dni = :dni,
                correo = :correo,
                telefono = :telefono,
                especialidad = :especialidad,
                updated_at = :updated_at
             WHERE id = :id"
        );
        $stmt->execute($payload);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM docentes WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function validate(array $data, ?int $ignoreId = null): array
    {
        $errors = [];

        foreach ([
            'nombres' => 'Los nombres son obligatorios.',
            'apellidos' => 'Los apellidos son obligatorios.',
            'dni' => 'El DNI es obligatorio.',
            'telefono' => 'El telefono es obligatorio.',
            'correo' => 'El correo es obligatorio.'
        ] as $field => $message) {
            if (trim((string) ($data[$field] ?? '')) === '') {
                $errors[$field] = $message;
            }
        }

        if (!isset($errors['dni'])) {
            $dniVal = trim((string) $data['dni']);
            if (!preg_match('/^[0-9]{8}$/', $dniVal)) {
                $errors['dni'] = 'El DNI debe tener exactamente 8 digitos numericos.';
            }
        }

        if (!isset($errors['telefono'])) {
            $telVal = trim((string) $data['telefono']);
            if (!preg_match('/^[0-9]{9}$/', $telVal)) {
                $errors['telefono'] = 'El telefono debe tener exactamente 9 digitos numericos.';
            }
        }

        if (!isset($errors['correo'])) {
            if (!filter_var((string) $data['correo'], FILTER_VALIDATE_EMAIL)) {
                $errors['correo'] = 'Ingresa un correo valido.';
            }
        }

        if (!isset($errors['dni']) && self::existsByDni((string) $data['dni'], $ignoreId)) {
            $errors['dni'] = 'Ya existe un docente registrado con este DNI.';
            $errors['duplicate'] = '¡Alerta! Ya existe un docente registrado con este DNI: ' . trim((string)$data['dni']);
        }

        return $errors;
    }

    private static function existsByDni(string $dni, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM docentes WHERE dni = :dni';
        $params = ['dni' => trim($dni)];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    private static function fields(array $data): array
    {
        return [
            'nombres' => trim((string) $data['nombres']),
            'apellidos' => trim((string) $data['apellidos']),
            'dni' => trim((string) $data['dni']),
            'correo' => trim((string) ($data['correo'] ?? '')) ?: null,
            'telefono' => trim((string) ($data['telefono'] ?? '')) ?: null,
            'especialidad' => trim((string) ($data['especialidad'] ?? '')) ?: null,
        ];
    }
}
