<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public const ROLES = [
        'admin' => 'Administrador',
        'operador' => 'Operador',
        'consulta' => 'Consulta',
    ];

    public const PERMISOS = [
        'admin' => ['ver', 'registrar', 'eliminar', 'configurar', 'administrar'],
        'operador' => ['ver', 'registrar'],
        'consulta' => ['ver'],
    ];

    public const INACTIVIDAD = 1800;

    public static function iniciar(array $u): void
    {
        session_regenerate_id(true);
        $_SESSION['auth'] = ['id' => (int)$u['id'], 'usuario' => $u['usuario'], 'nombre' => $u['nombre'], 'rol' => $u['rol'], 'ultimo' => time()];
        unset($_SESSION['csrf']);
    }

    public static function refrescar(array $u): void
    {
        $_SESSION['auth'] = ['id' => (int)$u['id'], 'usuario' => $u['usuario'], 'nombre' => $u['nombre'], 'rol' => $u['rol'], 'ultimo' => time()];
    }

    public static function cerrar(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
        }
        session_destroy();
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
        session_regenerate_id(true);
    }

    public static function usuario(): ?array
    {
        return $_SESSION['auth'] ?? null;
    }

    public static function expirada(): bool
    {
        $u = self::usuario();
        return $u !== null && time() - (int)$u['ultimo'] > self::INACTIVIDAD;
    }

    public static function puede(string $permiso): bool
    {
        $u = self::usuario();
        return $u !== null && in_array($permiso, self::PERMISOS[$u['rol']] ?? [], true);
    }

    public static function rol(string $rol): string
    {
        return self::ROLES[$rol] ?? $rol;
    }
}
