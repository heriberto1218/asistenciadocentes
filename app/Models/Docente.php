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

    public static function search(string $query): array
    {
        $like = '%' . $query . '%';
        $stmt = Database::connection()->prepare(
            "SELECT * FROM docentes
             WHERE nombres LIKE :q OR apellidos LIKE :q2 OR CONCAT(apellidos, ', ', nombres) LIKE :q3
             ORDER BY apellidos ASC, nombres ASC"
        );
        $stmt->execute(['q' => $like, 'q2' => $like, 'q3' => $like]);

        return $stmt->fetchAll();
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
            'correo' => 'El correo es obligatorio.',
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

        if (!isset($errors['correo']) && !filter_var((string) $data['correo'], FILTER_VALIDATE_EMAIL)) {
            $errors['correo'] = 'Ingresa un correo valido.';
        }

        $duplicateMessages = [];

        if (!isset($errors['dni'])) {
            $duplicate = self::findDuplicateTeacher('dni', (string) $data['dni'], $ignoreId);
            if ($duplicate) {
                $firstName = self::firstName((string) $duplicate['nombres']);
                $errors['dni'] = 'Ya existe un docente con este DNI, registrado por ' . $firstName . '.';
                $duplicateMessages[] = 'El DNI <strong>' . self::escape(trim((string) $data['dni'])) . '</strong> ya esta registrado por <strong>' . self::escape($firstName) . '</strong>.';
            }
        }

        if (!isset($errors['telefono'])) {
            $duplicate = self::findDuplicateTeacher('telefono', (string) $data['telefono'], $ignoreId);
            if ($duplicate) {
                $firstName = self::firstName((string) $duplicate['nombres']);
                $errors['telefono'] = 'Ya existe un docente con este telefono, registrado por ' . $firstName . '.';
                $duplicateMessages[] = 'El telefono <strong>' . self::escape(trim((string) $data['telefono'])) . '</strong> ya esta registrado por <strong>' . self::escape($firstName) . '</strong>.';
            }
        }

        if (!isset($errors['correo'])) {
            $duplicate = self::findDuplicateTeacher('correo', (string) $data['correo'], $ignoreId);
            if ($duplicate) {
                $firstName = self::firstName((string) $duplicate['nombres']);
                $errors['correo'] = 'Ya existe un docente con este correo, registrado por ' . $firstName . '.';
                $duplicateMessages[] = 'El correo <strong>' . self::escape(trim((string) $data['correo'])) . '</strong> ya esta registrado por <strong>' . self::escape($firstName) . '</strong>.';
            }
        }

        if ($duplicateMessages) {
            $errors['duplicate'] = count($duplicateMessages) === 1
                ? $duplicateMessages[0]
                : '<div class="text-start">Se encontraron los siguientes registros duplicados:<br><br>' . implode('<br>', array_map(fn($message) => '&bull; ' . $message, $duplicateMessages)) . '</div>';
        }

        return $errors;
    }

    private static function findDuplicateTeacher(string $field, string $value, ?int $ignoreId = null): ?array
    {
        $sql = "SELECT nombres FROM docentes WHERE {$field} = :value";
        $params = ['value' => trim($value)];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $duplicate = $stmt->fetch();

        return $duplicate ?: null;
    }

    private static function firstName(string $names): string
    {
        $parts = preg_split('/\s+/', trim($names));

        return $parts[0] ?? trim($names);
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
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
