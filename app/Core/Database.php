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
                observaciones TEXT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                INDEX clases_docente_fecha_index (docente_id, fecha),
                CONSTRAINT clases_docente_fk FOREIGN KEY (docente_id) REFERENCES docentes(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        self::addColumnIfMissing('clases_dictadas', 'firma', 'VARCHAR(160) NULL AFTER numero_horas');

        self::seedAdmin();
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

    private static function seedAdmin(): void
    {
        $stmt = self::connection()->query('SELECT COUNT(*) FROM users WHERE is_admin = 1');

        if ((int) $stmt->fetchColumn() === 0) {
            $now  = date('Y-m-d H:i:s');

            $insert = self::connection()->prepare(
                'INSERT INTO users (email, password, is_admin, created_at, updated_at) VALUES (:email, :password, 1, :created_at, :updated_at)'
            );
            $insert->execute([
                'email'      => 'admin@test.com',
                'password'   => 'admin123', // Contraseña guardada en texto plano
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
