<?php

declare(strict_types=1);

return [
    /*
     * En InfinityFree reemplaza estos valores por los datos de MySQL
     * que aparecen en Control Panel > MySQL Databases.
     */
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_DATABASE') ?: 'control_asistencia',
    'username' => getenv('DB_USERNAME') ?: 'user',
    'password' => getenv('DB_PASSWORD') ?: 'sdXuRdgmvHvUWu50FzqI',
    'charset' => 'utf8mb4',

    /*
     * Local/XAMPP: true permite crear la base de datos si no existe.
     * InfinityFree: cambia a false porque el hosting no permite CREATE DATABASE.
     */
    'auto_create_database' => true,
];
