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

        $stmt = $this->db->prepare('SELECT id, email, password, is_admin FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Comparación directa en texto plano (sin encriptación)
        if (!$user || $password !== $user['password']) {
            $_SESSION['flash']['error'] = 'Email o contraseña incorrectos';
            header('Location: /login');
            exit;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'is_admin' => (bool) $user['is_admin']
        ];

        $_SESSION['flash']['success'] = 'Bienvenido ' . $email;

        $redirect = $user['is_admin'] ? '/admin/dashboard' : '/';
        header('Location: ' . $redirect);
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
