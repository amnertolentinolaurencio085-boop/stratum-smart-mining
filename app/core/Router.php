<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\UsuarioModel;

final class Router
{
    private array $routes = [
        ['GET', 'login', 'AuthController', 'loginForm', 'publico'],
        ['POST', 'login', 'AuthController', 'login', 'publico'],
        ['POST', 'logout', 'AuthController', 'logout', 'sesion'],
        ['GET', 'cuenta', 'CuentaController', 'index', 'sesion'],
        ['POST', 'cuenta/password', 'CuentaController', 'password', 'sesion'],
        ['GET', '', 'DashboardController', 'index', 'ver'],
        ['GET', 'gemelo', 'GemeloController', 'index', 'ver'],
        ['GET', 'modulos', 'ModulosController', 'index', 'ver'],
        ['GET', 'reportes', 'ReportesController', 'index', 'ver'],
        ['GET', 'auditoria', 'AuditoriaController', 'index', 'administrar'],
        ['GET', 'usuarios', 'UsuariosController', 'index', 'administrar'],
        ['GET', 'usuarios/nuevo', 'UsuariosController', 'nuevo', 'administrar'],
        ['POST', 'usuarios/guardar', 'UsuariosController', 'guardar', 'administrar'],
        ['GET', 'usuarios/editar/(\d+)', 'UsuariosController', 'editar', 'administrar'],
        ['POST', 'usuarios/actualizar/(\d+)', 'UsuariosController', 'actualizar', 'administrar'],
        ['GET', 'flota', 'ModulosController', 'flota', 'ver'],
        ['GET', 'despacho', 'ModulosController', 'despacho', 'ver'],
        ['GET', 'mantenimiento', 'ModulosController', 'mantenimiento', 'ver'],
        ['GET', 'modulos/(\d+)', '@modulo', 'index', 'ver'],
        ['GET', 'modulos/(\d+)/nuevo', '@modulo', 'nuevo', 'registrar'],
        ['POST', 'modulos/(\d+)/guardar', '@modulo', 'guardar', 'registrar'],
        ['GET', 'modulos/(\d+)/editar/(\d+)', '@modulo', 'editar', 'registrar'],
        ['POST', 'modulos/(\d+)/actualizar/(\d+)', '@modulo', 'actualizar', 'registrar'],
        ['POST', 'modulos/(\d+)/eliminar/(\d+)', '@modulo', 'eliminar', 'eliminar'],
        ['GET', 'modulos/(\d+)/ficha/(\d+)', '@modulo', 'ficha', 'ver'],
        ['GET', 'modulos/(\d+)/listado', '@modulo', 'listado', 'ver'],
        ['POST', 'modulos/(\d+)/config/guardar', '@modulo', 'guardarConfig', 'configurar'],
        ['POST', 'modulos/(\d+)/config/eliminar/(\d+)', '@modulo', 'eliminarConfig', 'configurar'],
    ];

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->ruta($uri);

        foreach ($this->routes as [$m, $pattern, $controller, $action, $permiso]) {
            if ($m !== $method || !preg_match('#^' . $pattern . '$#', $path, $args)) continue;
            if ($permiso !== 'publico' && !$this->autorizar($permiso, $method, $uri)) return;
            $args = array_map('intval', array_slice($args, 1));
            if ($controller === '@modulo') {
                $id = array_shift($args);
                $meta = modulos()[$id] ?? null;
                if (!$meta) break;
                if (!Auth::puedeModulo($id)) { $this->denegar('Este módulo no está asignado a tu cuenta. Si lo necesitas, pide acceso al administrador.'); return; }
                $class = 'App\\Controllers\\' . $meta['controller'];
            } else {
                $class = 'App\\Controllers\\' . $controller;
            }
            (new $class())->$action(...$args);
            return;
        }
        if (!$this->sesionActiva()) { $this->irALogin($method, $uri); return; }
        http_response_code(404);
        View::render('errors/404', ['mensaje' => 'La página solicitada no existe.', 'titulo' => 'No encontrado', 'activo' => '']);
    }

    private function ruta(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $base = base_path();
        if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
        return trim(preg_replace('#^/?(public/)?(index\.php)?#', '', $path), '/');
    }

    private function autorizar(string $permiso, string $method, string $uri): bool
    {
        if (!$this->sesionActiva()) { $this->irALogin($method, $uri); return false; }
        if ($permiso === 'sesion' || Auth::puede($permiso)) return true;
        $this->denegar();
        return false;
    }

    private function denegar(?string $mensaje = null): void
    {
        http_response_code(403);
        View::render('errors/403', ['titulo' => 'Acceso restringido', 'activo' => '', 'mensaje' => $mensaje]);
    }

    private function sesionActiva(): bool
    {
        $s = Auth::usuario();
        if (!$s) return false;
        if (Auth::expirada()) {
            Auth::cerrar();
            flash('Tu sesión expiró por inactividad. Vuelve a iniciar sesión.');
            return false;
        }
        $u = (new UsuarioModel())->find((int)$s['id']);
        if (!$u || !(int)$u['activo']) {
            Auth::cerrar();
            flash('Tu cuenta fue desactivada. Contacta al administrador.');
            return false;
        }
        Auth::refrescar($u);
        Auth::fijarModulos($u['rol'] === 'admin' ? null : (new UsuarioModel())->modulosAsignados((int)$u['id']));
        Model::$autor = $u['usuario'];
        return true;
    }

    private function irALogin(string $method, string $uri): void
    {
        if ($method === 'GET') {
            $query = parse_url($uri, PHP_URL_QUERY);
            $destino = $this->ruta($uri) . ($query ? '?' . $query : '');
            if (!str_contains($destino, '//') && !str_starts_with($destino, 'login')) $_SESSION['destino'] = $destino;
        }
        header('Location: ' . url('login'), true, 303);
    }
}
