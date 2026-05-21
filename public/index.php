<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;

$sessionPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);
session_start();
date_default_timezone_set('America/Lima');

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

try {
    Database::migrate();
} catch (Throwable $exception) {
    http_response_code(500);
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<title>Error de base de datos</title></head><body class="bg-light">';
    echo '<main class="container py-5"><div class="alert alert-danger shadow-sm">';
    echo '<h1 class="h4">No se pudo conectar a MariaDB</h1>';
    echo '<p class="mb-2">Inicia MySQL/MariaDB desde XAMPP y verifica las credenciales en <strong>config/database.php</strong>.</p>';
    echo '<code>' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '</code>';
    echo '</div></main></body></html>';
    exit;
}

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';

$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

$router->dispatch(strtoupper($method), $uri);
