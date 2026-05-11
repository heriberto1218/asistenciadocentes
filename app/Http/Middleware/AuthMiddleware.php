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
        return self::isAuthenticated() && $_SESSION['user']['is_admin'] === true;
    }

    public static function getCurrentUser()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function requireAdmin()
    {
        if (!self::isAdmin()) {
            $_SESSION['flash']['error'] = 'Acceso denegado. Se requieren permisos de administrador.';
            header('Location: /');
            exit;
        }
    }

    public static function requireAuth()
    {
        if (!self::isAuthenticated()) {
            $_SESSION['flash']['error'] = 'Debe iniciar sesión para continuar.';
            header('Location: /login');
            exit;
        }
    }
}
