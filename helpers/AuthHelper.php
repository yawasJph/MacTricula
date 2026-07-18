<?php

class AuthHelper
{
    public static function check()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    public static function hasRole($role)
    {
        self::check();
        return $_SESSION['rol'] === $role;
    }

    public static function hasAnyRole($roles)
    {
        self::check();
        return in_array($_SESSION['rol'], $roles);
    }

    public static function requireRole($role)
    {
        if (!self::hasRole($role)) {
            header('Location: index.php?controller=dashboard&action=index');
            exit;
        }
    }

    public static function requireAnyRole($roles)
    {
        if (!self::hasAnyRole($roles)) {
            header('Location: index.php?controller=dashboard&action=index');
            exit;
        }
    }

    public static function isAdmin()
    {
        return self::hasRole('admin');
    }

    public static function isDocente()
    {
        return self::hasRole('docente');
    }

    public static function isEstudiante()
    {
        return self::hasRole('estudiante');
    }
}
