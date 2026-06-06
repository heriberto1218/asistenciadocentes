<?php

namespace App\Http\Middleware;

class AuthMiddleware
{
    public static function isAuthenticated()
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    public static function isAdmin()
    {
        return self::isAuthenticated() && ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    public static function isDocente()
    {
        return self::isAuthenticated() && ($_SESSION['user']['role'] ?? '') === 'docente';
    }

    public static function getCurrentUser()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function getDocenteId()
    {
        return $_SESSION['user']['docente_id'] ?? null;
    }

    public static function requireAdmin()
    {
        if (!self::isAdmin()) {
            $_SESSION['flash']['error'] = 'Acceso denegado. Se requieren permisos de administrador.';
            header('Location: /');
            exit;
        }
    }

    public static function requireDocente()
    {
        if (!self::isDocente()) {
            $_SESSION['flash']['error'] = 'Acceso denegado. Debe iniciar sesión como docente.';
            header('Location: /docente/login');
            exit;
        }
    }

    public static function requireAuth()
    {
        if (!self::isAuthenticated()) {
            $_SESSION['flash']['error'] = 'Debe iniciar sesión para continuar.';
            $redirect = strpos($_SERVER['REQUEST_URI'] ?? '', '/docente') === 0 ? '/docente/login' : '/login';
            header('Location: ' . $redirect);
            exit;
        }
    }
}
