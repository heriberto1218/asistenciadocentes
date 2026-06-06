<?php

namespace App\Http\Controllers;

use App\Core\Database;
use App\Core\View;

class AuthController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function login()
    {
        return View::render('auth/login', [
            'title' => 'Iniciar Sesión - Administrador',
        ]);
    }

    public function authenticate()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['flash']['error'] = 'Email y contraseña son requeridos';
            header('Location: /login');
            exit;
        }

        $stmt = $this->db->prepare('SELECT id, email, password, is_admin, role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user || $password !== $user['password']) {
            $_SESSION['flash']['error'] = 'Email o contraseña incorrectos';
            header('Location: /login');
            exit;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'is_admin' => (bool) $user['is_admin'],
            'role' => $user['role'] ?? 'admin',
        ];

        $_SESSION['flash']['success'] = 'Bienvenido ' . $email;

        $redirect = ($user['role'] ?? 'admin') === 'admin' ? '/admin/dashboard' : '/docente/dashboard';
        header('Location: ' . $redirect);
        exit;
    }

    public function docenteLogin()
    {
        if (\App\Http\Middleware\AuthMiddleware::isDocente()) {
            header('Location: /docente/dashboard');
            exit;
        }

        return View::render('docente/login', [
            'title' => 'Acceso Docente',
        ]);
    }

    public function docenteAuthenticate()
    {
        $dni = trim($_POST['dni'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($dni) || empty($password)) {
            $_SESSION['flash']['error'] = 'DNI y contraseña son requeridos';
            header('Location: /docente/login');
            exit;
        }

        if ($dni !== $password) {
            $_SESSION['flash']['error'] = 'DNI o contraseña incorrectos';
            header('Location: /docente/login');
            exit;
        }

        if (!preg_match('/^[0-9]{8,15}$/', $dni)) {
            $_SESSION['flash']['error'] = 'DNI inválido';
            header('Location: /docente/login');
            exit;
        }

        $stmt = $this->db->prepare('SELECT id, dni, nombres, apellidos, correo FROM docentes WHERE dni = ?');
        $stmt->execute([$dni]);
        $docente = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$docente) {
            $_SESSION['flash']['error'] = 'DNI no registrado como docente';
            header('Location: /docente/login');
            exit;
        }

        // Crear o actualizar usuario en tabla users para este docente
        $stmtUser = $this->db->prepare('SELECT id FROM users WHERE docente_id = ?');
        $stmtUser->execute([$docente['id']]);
        $existingUser = $stmtUser->fetch(\PDO::FETCH_ASSOC);

        $now = date('Y-m-d H:i:s');

        if ($existingUser) {
            $updateStmt = $this->db->prepare(
                "UPDATE users SET password = :password, updated_at = :updated_at WHERE id = :id"
            );
            $updateStmt->execute([
                'password' => $dni,
                'updated_at' => $now,
                'id' => $existingUser['id'],
            ]);
            $userId = (int) $existingUser['id'];
        } else {
            $insertStmt = $this->db->prepare(
                "INSERT INTO users (email, password, is_admin, role, docente_id, created_at, updated_at)
                 VALUES (:email, :password, 0, 'docente', :docente_id, :created_at, :updated_at)"
            );
            $insertStmt->execute([
                'email' => $dni,
                'password' => $dni,
                'docente_id' => $docente['id'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $userId = (int) $this->db->lastInsertId();
        }

        $_SESSION['user'] = [
            'id' => $userId,
            'email' => $dni,
            'is_admin' => false,
            'role' => 'docente',
            'docente_id' => (int) $docente['id'],
            'docente_nombres' => $docente['nombres'],
            'docente_apellidos' => $docente['apellidos'],
        ];

        $_SESSION['flash']['success'] = 'Bienvenido, ' . $docente['nombres'] . ' ' . $docente['apellidos'];
        header('Location: /docente/dashboard');
        exit;
    }

    public function logout()
    {
        unset($_SESSION['user']);
        $_SESSION['flash']['success'] = 'Sesión cerrada correctamente';
        header('Location: /');
        exit;
    }
}
