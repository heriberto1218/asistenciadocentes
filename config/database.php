<?php

declare(strict_types=1);

return [
    /*
     * En InfinityFree reemplaza estos valores por los datos de MySQL
     * que aparecen en Control Panel > MySQL Databases.
     */
    'host' => getenv('DB_HOST') ?: 'sql207.infinityfree.com',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_DATABASE') ?: 'if0_41948571_db_docentes',
    'username' => getenv('DB_USERNAME') ?: 'if0_41948571',
    'password' => getenv('DB_PASSWORD') ?: '59OpyZuEnrvvO',
    'charset' => 'utf8mb4',

    /*
     * Local/XAMPP: true permite crear la base de datos si no existe.
     * InfinityFree: cambia a false porque el hosting no permite CREATE DATABASE.
     */
    'auto_create_database' => false,
];
