# Control de asistencia MVC

Aplicacion web en PHP con arquitectura MVC inspirada en Laravel. Incluye un formulario profesional con Bootstrap para registrar docentes y otro formulario para registrar las horas de clases dictadas.

## Estructura

- `routes/web.php`: rutas de la aplicacion.
- `app/Http/Controllers/DocenteController.php`: controlador de docentes.
- `app/Http/Controllers/ClaseController.php`: controlador de clases dictadas.
- `app/Models/Docente.php`: modelo de docentes.
- `app/Models/ClaseDictada.php`: modelo de clases y horas dictadas.
- `app/Core`: router, vista y conexion MariaDB.
- `resources/views`: vistas de la interfaz.
- `public/index.php`: punto de entrada web.
- `config/database.php`: credenciales de MariaDB.
- `database/schema.sql`: script SQL de referencia para MariaDB.

## Base de datos

La aplicacion usa MariaDB/MySQL con estos datos por defecto:

- Host: `127.0.0.1`
- Puerto: `3306`
- Base de datos: `control_asistencia`
- Usuario: `root`
- Password: vacio

Antes de abrir la aplicacion, inicia MySQL/MariaDB desde XAMPP. La base de datos y las tablas se crean automaticamente.

## Ejecutar

Con PHP disponible:

```bash
php -S 127.0.0.1:8000 -t public
```

En esta maquina tambien puede ejecutarse con XAMPP:

```powershell
& 'C:\xampp3\php\php.exe' -S 127.0.0.1:8000 -t public
```

Luego abrir `http://127.0.0.1:8000`.

## Subir a InfinityFree

El proyecto ya incluye `index.php` y `.htaccess` en la raiz para poder subirlo completo a `htdocs`.

Pasos resumidos:

1. Crea una base MySQL en InfinityFree.
2. Edita `config/database.php` con el host, usuario, password y nombre de base de InfinityFree.
3. Cambia `'auto_create_database' => false`.
4. Sube todo el proyecto a `htdocs`.

Guia completa: `INFINITYFREE.md`.
