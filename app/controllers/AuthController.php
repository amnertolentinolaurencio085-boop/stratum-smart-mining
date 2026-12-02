<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\AuditoriaModel;
use App\Models\UsuarioModel;

final class AuthController extends Controller
{
    private const MAX_INTENTOS = 5;
    private const MINUTOS_BLOQUEO = 5;

    public function loginForm(): void
    {
        if (Auth::usuario()) $this->redirect('');
        $this->render('auth/login', ['titulo' => 'Iniciar sesión', 'usuario' => '', 'error' => null, 'aviso' => flash()], 'layouts/auth');
    }

    public function login(): void
    {
        csrf_check();
        $usuario = mb_strtolower(trim((string)($_POST['usuario'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $error = $this->autenticar($usuario, $password);
        if ($error !== null) {
            http_response_code(401);
            $this->render('auth/login', ['titulo' => 'Iniciar sesión', 'usuario' => $usuario, 'error' => $error, 'aviso' => null], 'layouts/auth');
            return;
        }
        $destino = $_SESSION['destino'] ?? '';
        unset($_SESSION['destino']);
        flash('Bienvenido, ' . Auth::usuario()['nombre'] . '.');
        $this->redirect($destino);
    }

    public function logout(): void
    {
        csrf_check();
        $u = Auth::usuario();
        if ($u) (new AuditoriaModel())->registrar('Cierre de sesión', "{$u['nombre']} cerró sesión.", $u['usuario']);
        Auth::cerrar();
        flash('Sesión cerrada correctamente.');
        $this->redirect('login');
    }

    private function autenticar(string $usuario, string $password): ?string
    {
        if ($usuario === '' || $password === '') return 'Ingresa tu usuario y tu contraseña.';
        $modelo = new UsuarioModel();
        $u = $modelo->buscarPorUsuario($usuario);
        $valida = password_verify($password, $u['password_hash'] ?? '$2y$10$DuHOGsf3SqgXK6HgJu6YgeyGvXYjFqh/J.Srpr5e1dMBpMVCbQqx2');
        $auditoria = new AuditoriaModel();

        if ($u && $modelo->bloqueadoHasta((int)$u['id'])) {
            return 'Cuenta bloqueada temporalmente por varios intentos fallidos. Intenta de nuevo en unos minutos.';
        }
        if (!$u || !$valida) {
            if ($u) {
                $intentos = $modelo->registrarFallo((int)$u['id']);
                if ($intentos >= self::MAX_INTENTOS) {
                    $modelo->bloquear((int)$u['id'], self::MINUTOS_BLOQUEO);
                    $auditoria->registrar('Bloqueo', "Cuenta «{$usuario}» bloqueada " . self::MINUTOS_BLOQUEO . ' min por intentos fallidos.', $usuario);
                    return 'Demasiados intentos fallidos. La cuenta quedó bloqueada ' . self::MINUTOS_BLOQUEO . ' minutos.';
                }
            }
            $auditoria->registrar('Acceso fallido', "Intento de inicio de sesión fallido para «{$usuario}».", null);
            return 'Usuario o contraseña incorrectos.';
        }
        if (!(int)$u['activo']) return 'Tu cuenta está desactivada. Contacta al administrador.';

        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) $modelo->cambiarPassword((int)$u['id'], password_hash($password, PASSWORD_DEFAULT));
        $modelo->registrarAcceso((int)$u['id']);
        Auth::iniciar($u);
        $auditoria->registrar('Inicio de sesión', "{$u['nombre']} inició sesión.", $u['usuario']);
        return null;
    }
}
