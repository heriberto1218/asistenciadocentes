<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Justificacion
{
    private const MAX_BYTES = 8388608;
    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif', 'webp'];

    public static function all(): array
    {
        return Database::connection()
            ->query(
                "SELECT j.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente_nombre
                 FROM justificaciones j
                 LEFT JOIN docentes d ON d.id = j.docente_id
                 ORDER BY j.created_at DESC"
            )
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT j.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente_nombre
             FROM justificaciones j
             LEFT JOIN docentes d ON d.id = j.docente_id
             WHERE j.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $justificacion = $stmt->fetch();
        return $justificacion ?: null;
    }

    public static function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $stmt = Database::connection()->prepare(
            "INSERT INTO justificaciones
                (docente_id, dni, nombres, apellidos, telefono, tipo, motivo,
                 clase_a_dictar, aula, fecha_justificacion,
                 archivo_path, archivo_nombre, archivo_tipo,
                 created_at, updated_at)
             VALUES
                (:docente_id, :dni, :nombres, :apellidos, :telefono, :tipo, :motivo,
                 :clase_a_dictar, :aula, :fecha_justificacion,
                 :archivo_path, :archivo_nombre, :archivo_tipo,
                 :created_at, :updated_at)"
        );

        $stmt->execute(self::fields($data) + [
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function recientes(int $limite = 10): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT j.*, CONCAT(d.apellidos, ', ', d.nombres) AS docente_nombre
             FROM justificaciones j
             LEFT JOIN docentes d ON d.id = j.docente_id
             ORDER BY j.created_at DESC
             LIMIT :limite"
        );
        $stmt->bindValue('limite', $limite, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function contar(): int
    {
        return (int) Database::connection()
            ->query('SELECT COUNT(*) FROM justificaciones')
            ->fetchColumn();
    }

    public static function validate(array $data, ?array $file): array
    {
        $errors = [];

        $hasFile = is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        $required = [
            'dni' => 'Ingresa el DNI.',
            'nombres' => 'Ingresa los nombres.',
            'apellidos' => 'Ingresa los apellidos.',
            'telefono' => 'Ingresa el telefono.',
            'motivo' => 'Ingresa el motivo.',
            'clase_a_dictar' => 'Ingresa la clase a dictar.',
            'aula' => 'Ingresa el aula.',
            'fecha_justificacion' => 'Selecciona la fecha.',
        ];

        foreach ($required as $field => $message) {
            if (trim((string) ($data[$field] ?? '')) === '') {
                $errors[$field] = $message;
            }
        }

        if (!isset($errors['dni']) && !preg_match('/^[0-9]{8,15}$/', trim((string) $data['dni']))) {
            $errors['dni'] = 'El DNI debe contener solo numeros, minimo 8 digitos.';
        }

        if (!isset($errors['telefono']) && !preg_match('/^[0-9]{6,15}$/', trim((string) $data['telefono']))) {
            $errors['telefono'] = 'El telefono debe contener solo numeros, minimo 6 digitos.';
        }

        $tipo = trim((string) ($data['tipo'] ?? ''));
        if (!in_array($tipo, ['asistencia', 'permiso'], true)) {
            $errors['tipo'] = 'Selecciona un tipo valido.';
        }

        if (!$hasFile) {
            $errors['archivo'] = 'Sube un documento Word, PDF o imagen.';
            return $errors;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $errors['archivo'] = 'No se pudo subir el archivo.';
            return $errors;
        }

        if ((int) ($file['size'] ?? 0) > self::MAX_BYTES) {
            $errors['archivo'] = 'El archivo no debe superar los 8 MB.';
        }

        $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            $errors['archivo'] = 'El archivo debe ser PDF, Word o imagen.';
        }

        return $errors;
    }

    public static function storeFile(?array $file): array
    {
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [];
        }

        $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $storageDir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'justificaciones';

        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0777, true);
        }

        $storedName = date('YmdHis') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
        $targetPath = $storageDir . DIRECTORY_SEPARATOR . $storedName;
        move_uploaded_file((string) $file['tmp_name'], $targetPath);

        return [
            'archivo_path' => 'justificaciones/' . $storedName,
            'archivo_nombre' => (string) $file['name'],
            'archivo_tipo' => (string) ($file['type'] ?? 'application/octet-stream'),
        ];
    }

    private static function fields(array $data): array
    {
        $docenteId = $data['docente_id'] ?? null;
        return [
            'docente_id' => $docenteId !== '' && $docenteId !== null ? (int) $docenteId : null,
            'dni' => trim((string) ($data['dni'] ?? '')),
            'nombres' => trim((string) ($data['nombres'] ?? '')),
            'apellidos' => trim((string) ($data['apellidos'] ?? '')),
            'telefono' => trim((string) ($data['telefono'] ?? '')),
            'tipo' => trim((string) ($data['tipo'] ?? 'permiso')),
            'motivo' => trim((string) ($data['motivo'] ?? '')),
            'clase_a_dictar' => trim((string) ($data['clase_a_dictar'] ?? '')),
            'aula' => trim((string) ($data['aula'] ?? '')),
            'fecha_justificacion' => trim((string) ($data['fecha_justificacion'] ?? date('Y-m-d'))),
            'archivo_path' => $data['archivo_path'] ?? null,
            'archivo_nombre' => $data['archivo_nombre'] ?? null,
            'archivo_tipo' => $data['archivo_tipo'] ?? null,
        ];
    }
}
