# Subir a InfinityFree

## 1. Crear la base de datos

En InfinityFree entra a:

`Control Panel > MySQL Databases`

Crea una base de datos y guarda estos datos:

- MySQL Hostname
- MySQL Database Name
- MySQL Username
- MySQL Password

## 2. Configurar la conexion

Edita:

`config/database.php`

Ejemplo:

```php
return [
    'host' => getenv('DB_HOST') ?: 'sqlXXX.infinityfree.com',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_DATABASE') ?: 'if0_XXXXXXX_control_asistencia',
    'username' => getenv('DB_USERNAME') ?: 'if0_XXXXXXX',
    'password' => getenv('DB_PASSWORD') ?: 'TU_PASSWORD',
    'charset' => 'utf8mb4',
    'auto_create_database' => false,
];
```

Importante: en InfinityFree `auto_create_database` debe estar en `false`.

## 3. Subir archivos

Sube todo el contenido de este proyecto dentro de la carpeta `htdocs` de InfinityFree:

- `.htaccess`
- `index.php`
- `app`
- `config`
- `database`
- `public`
- `resources`
- `routes`

No necesitas ejecutar `php -S` en InfinityFree.

## 4. Tablas

La aplicacion crea las tablas automaticamente al abrir el sitio. Si prefieres hacerlo manualmente, importa este archivo desde phpMyAdmin:

`database/schema.sql`

## 5. Abrir el sitio

Abre tu dominio de InfinityFree. Las rutas principales son:

- `/docentes/crear`
- `/clases/crear`
- `/clases`
