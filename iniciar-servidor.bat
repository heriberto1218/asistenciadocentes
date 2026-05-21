@echo off
cd /d "%~dp0"

if not exist "C:\xampp3\php\php.exe" (
    echo No se encontro PHP en C:\xampp3\php\php.exe
    echo Verifica la ruta de XAMPP o inicia el servidor con el PHP que tenga pdo_mysql.
    pause
    exit /b 1
)

echo Iniciando Control de Asistencia en http://127.0.0.1:8000
echo Presiona Ctrl+C para detener el servidor.
"C:\xampp3\php\php.exe" -S 127.0.0.1:8000 -t public
