<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $config = self::config();
            self::$connection = self::connectToDatabase($config);
        }

        return self::$connection;
    }

    public static function migrate(): void
    {
        self::connection()->exec(
            "CREATE TABLE IF NOT EXISTS users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(150) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                is_admin BOOLEAN DEFAULT FALSE,
                role VARCHAR(20) NOT NULL DEFAULT 'admin',
                docente_id INT UNSIGNED NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        self::connection()->exec(
            "CREATE TABLE IF NOT EXISTS docentes (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                nombres VARCHAR(120) NOT NULL,
                apellidos VARCHAR(120) NOT NULL,
                dni VARCHAR(15) NOT NULL,
                correo VARCHAR(150) NULL,
                telefono VARCHAR(30) NULL,
                especialidad VARCHAR(160) NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                UNIQUE KEY docentes_dni_unique (dni)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        self::connection()->exec(
            "CREATE TABLE IF NOT EXISTS clases_dictadas (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                docente_id INT UNSIGNED NOT NULL,
                asignatura VARCHAR(180) NOT NULL,
                tema VARCHAR(220) NULL,
                fecha DATE NOT NULL,
                hora_inicio TIME NOT NULL,
                hora_termino TIME NOT NULL,
                aula VARCHAR(40) NOT NULL,
                numero_horas TINYINT UNSIGNED NOT NULL,
                firma VARCHAR(160) NULL,
                firma_termino VARCHAR(160) NULL,
                observaciones TEXT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                INDEX clases_docente_fecha_index (docente_id, fecha),
                CONSTRAINT clases_docente_fk FOREIGN KEY (docente_id) REFERENCES docentes(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        self::addColumnIfMissing('clases_dictadas', 'firma', 'VARCHAR(160) NULL AFTER numero_horas');
        self::addColumnIfMissing('clases_dictadas', 'firma_termino', 'VARCHAR(160) NULL AFTER firma');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_dni', 'VARCHAR(15) NULL AFTER observaciones');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_nombres', 'VARCHAR(120) NULL AFTER justificacion_dni');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_apellidos', 'VARCHAR(120) NULL AFTER justificacion_nombres');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_telefono', 'VARCHAR(30) NULL AFTER justificacion_apellidos');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_motivo', 'TEXT NULL AFTER justificacion_telefono');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_clase', 'VARCHAR(180) NULL AFTER justificacion_motivo');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_aula', 'VARCHAR(40) NULL AFTER justificacion_clase');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_archivo_path', 'VARCHAR(255) NULL AFTER justificacion_aula');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_archivo_nombre', 'VARCHAR(180) NULL AFTER justificacion_archivo_path');
        self::addColumnIfMissing('clases_dictadas', 'justificacion_archivo_tipo', 'VARCHAR(120) NULL AFTER justificacion_archivo_nombre');


        // Migrar columna antigua si existe: justificacion_nombres_apellidos -> justificacion_nombres + justificacion_apellidos
        self::migrateOldNombresApellidos();

        // Tabla de justificaciones independientes
        self::connection()->exec(
            "CREATE TABLE IF NOT EXISTS justificaciones (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                docente_id INT UNSIGNED NULL,
                dni VARCHAR(15) NOT NULL,
                nombres VARCHAR(120) NOT NULL,
                apellidos VARCHAR(120) NOT NULL,
                telefono VARCHAR(30) NOT NULL,
                tipo VARCHAR(20) NOT NULL DEFAULT 'permiso',
                motivo TEXT NOT NULL,
                clase_a_dictar VARCHAR(180) NOT NULL,
                aula VARCHAR(40) NOT NULL,
                fecha_justificacion DATE NOT NULL,
                archivo_path VARCHAR(255) NULL,
                archivo_nombre VARCHAR(180) NULL,
                archivo_tipo VARCHAR(120) NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                INDEX justificaciones_fecha_index (fecha_justificacion),
                CONSTRAINT justificaciones_docente_fk FOREIGN KEY (docente_id)
                    REFERENCES docentes(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // Tabla de notificaciones
        self::connection()->exec(
            "CREATE TABLE IF NOT EXISTS notificaciones (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                tipo VARCHAR(50) NOT NULL DEFAULT 'justificacion',
                titulo VARCHAR(255) NOT NULL,
                mensaje TEXT NOT NULL,
                clase_id INT UNSIGNED NULL,
                justificacion_id INT UNSIGNED NULL,
                leida BOOLEAN DEFAULT FALSE,
                created_at DATETIME NOT NULL,
                INDEX notificaciones_leida_index (leida),
                INDEX notificaciones_created_at_index (created_at),
                CONSTRAINT notificaciones_clase_fk FOREIGN KEY (clase_id)
                    REFERENCES clases_dictadas(id)
                    ON DELETE SET NULL,
                CONSTRAINT notificaciones_justificacion_fk FOREIGN KEY (justificacion_id)
                    REFERENCES justificaciones(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // Agregar columna justificacion_id si la tabla ya existia sin ella
        self::addColumnIfMissing('notificaciones', 'justificacion_id', 'INT UNSIGNED NULL AFTER clase_id');

        // Agregar columnas role y docente_id a users para login de docentes
        self::addColumnIfMissing('users', 'role', "VARCHAR(20) NOT NULL DEFAULT 'admin' AFTER is_admin");
        self::addColumnIfMissing('users', 'docente_id', 'INT UNSIGNED NULL AFTER role');

        // Tabla de configuraciones
        self::connection()->exec(
            "CREATE TABLE IF NOT EXISTS settings (
                `key` VARCHAR(100) PRIMARY KEY,
                `value` TEXT NOT NULL,
                updated_at DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        self::seedSetting('working_hours_enabled', '0');
        self::seedSetting('working_hours_start', '13:00');
        self::seedSetting('working_hours_end', '23:59');

        self::seedAdmin();
        self::seedDocentesUsers();
    }

    private static function config(): array
    {
        return require dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
    }

    private static function connectToDatabase(array $config): PDO
    {
        try {
            return self::pdo($config, true);
        } catch (PDOException $exception) {
            if (str_contains($exception->getMessage(), 'could not find driver')) {
                throw new RuntimeException('No se pudo cargar el driver PDO MySQL. Si estás usando un PHP distinto al de XAMPP, asegúrate de habilitar extension=pdo_mysql en tu php.ini.');
            }

            if (($config['auto_create_database'] ?? false) === true) {
                self::ensureDatabaseExists($config);
                return self::pdo($config, true);
            }

            throw new RuntimeException('No se pudo conectar a MariaDB/MySQL. Revisa host, base de datos, usuario y password en config/database.php.');
        }
    }

    private static function pdo(array $config, bool $withDatabase): PDO
    {
        $database = $withDatabase ? ";dbname={$config['database']}" : '';

        return new PDO(
            "mysql:host={$config['host']};port={$config['port']}{$database};charset={$config['charset']}",
            $config['username'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    private static function ensureDatabaseExists(array $config): void
    {
        try {
            $pdo = self::pdo($config, false);
            $database = str_replace('`', '``', $config['database']);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET {$config['charset']} COLLATE utf8mb4_unicode_ci");
        } catch (PDOException $exception) {
            if (str_contains($exception->getMessage(), 'could not find driver')) {
                throw new RuntimeException('No se pudo cargar el driver PDO MySQL. Si estás usando un PHP distinto al de XAMPP, asegúrate de habilitar extension=pdo_mysql en tu php.ini.');
            }
            throw new RuntimeException('No se pudo preparar la base de datos MariaDB/MySQL. En hosting compartido crea la base desde el panel y coloca auto_create_database en false.');
        }
    }

    private static function addColumnIfMissing(string $table, string $column, string $definition): void
    {
        $stmt = self::connection()->prepare(
            "SELECT COUNT(*)
             FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = :table
                AND COLUMN_NAME = :column"
        );
        $stmt->execute([
            'table' => $table,
            'column' => $column,
        ]);

        if ((int) $stmt->fetchColumn() === 0) {
            self::connection()->exec("ALTER TABLE {$table} ADD COLUMN {$column} {$definition}");
        }
    }

    private static function seedSetting(string $key, string $value): void
    {
        $stmt = self::connection()->prepare('SELECT COUNT(*) FROM settings WHERE `key` = :key');
        $stmt->execute(['key' => $key]);

        if ((int) $stmt->fetchColumn() === 0) {
            $insert = self::connection()->prepare(
                'INSERT INTO settings (`key`, `value`, updated_at) VALUES (:key, :value, :updated_at)'
            );
            $insert->execute([
                'key' => $key,
                'value' => $value,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private static function seedAdmin(): void
    {
        $stmt = self::connection()->prepare('SELECT COUNT(*) FROM users WHERE email = :email');
        $stmt->execute(['email' => 'admin@test.com']);

        $now = date('Y-m-d H:i:s');

        if ((int) $stmt->fetchColumn() === 0) {
            $insert = self::connection()->prepare(
                "INSERT INTO users (email, password, is_admin, role, created_at, updated_at) VALUES (:email, :password, 1, 'admin', :created_at, :updated_at)"
            );
            $insert->execute([
                'email'      => 'admin@test.com',
                'password'   => 'admin123',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return;
        }

        $update = self::connection()->prepare(
            "UPDATE users SET password = :password, is_admin = 1, role = 'admin', updated_at = :updated_at WHERE email = :email"
        );
        $update->execute([
            'email' => 'admin@test.com',
            'password' => 'admin123',
            'updated_at' => $now,
        ]);
    }

    private static function seedDocentesUsers(): void
    {
        $now = date('Y-m-d H:i:s');
        $docentes = self::connection()->query("SELECT id, dni, nombres, apellidos FROM docentes")->fetchAll();

        foreach ($docentes as $docente) {
            $dni = (string) $docente['dni'];
            $stmt = self::connection()->prepare('SELECT COUNT(*) FROM users WHERE docente_id = :docente_id');
            $stmt->execute(['docente_id' => $docente['id']]);

            if ((int) $stmt->fetchColumn() === 0) {
                $insert = self::connection()->prepare(
                    "INSERT INTO users (email, password, is_admin, role, docente_id, created_at, updated_at)
                     VALUES (:email, :password, 0, 'docente', :docente_id, :created_at, :updated_at)"
                );
                $insert->execute([
                    'email'       => $dni,
                    'password'    => $dni,
                    'docente_id'  => $docente['id'],
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }
    }

    private static function migrateOldNombresApellidos(): void
    {
        $stmt = self::connection()->prepare(
            "SELECT COUNT(*)
             FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'clases_dictadas'
                AND COLUMN_NAME = 'justificacion_nombres_apellidos'"
        );
        $stmt->execute();

        if ((int) $stmt->fetchColumn() > 0) {
            // Copy data from old column to new columns
            self::connection()->exec(
                "UPDATE clases_dictadas
                 SET justificacion_nombres = justificacion_nombres_apellidos
                 WHERE justificacion_nombres IS NULL
                   AND justificacion_nombres_apellidos IS NOT NULL"
            );
            // Drop old column
            self::connection()->exec('ALTER TABLE clases_dictadas DROP COLUMN justificacion_nombres_apellidos');
        }
    }
}
