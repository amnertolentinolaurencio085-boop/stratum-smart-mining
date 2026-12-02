<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\AuditoriaModel;
use App\Models\UsuarioModel;

final class UsuariosController extends Controller
{
    use ReglasUsuario;

    private UsuarioModel $modelo;

    public function __construct() { $this->modelo = new UsuarioModel(); }

    public function index(): void
    {
        $this->render('usuarios/index', ['titulo' => 'Usuarios', 'activo' => 'usuarios', 'usuarios' => $this->modelo->all(), 'roles' => Auth::ROLES, 'permisos' => Auth::PERMISOS, 'yo' => (int)Auth::usuario()['id']]);
    }

    public function nuevo(): void
    {
        $this->formulario(['nombre' => '', 'usuario' => '', 'rol' => 'operador', 'activo' => 1], [], null);
    }

    public function guardar(): void
    {
        csrf_check();
        [$d, $errores] = $this->validar($_POST, null);
        if ($errores) { $this->formulario($_POST, $errores, null, 422); return; }
        $d['password_hash'] = password_hash((string)$_POST['password'], PASSWORD_DEFAULT);
        $this->modelo->crear($d);
        $this->auditar('Usuario creado', "Se creó el usuario «{$d['usuario']}» con rol " . Auth::rol($d['rol']) . '.');
        flash("Usuario «{$d['usuario']}» creado.");
        $this->redirect('usuarios');
    }

    public function editar(int $id): void
    {
        $u = $this->modelo->find($id) ?? $this->notFound('El usuario no existe.');
        $this->formulario($u, [], $id);
    }

    public function actualizar(int $id): void
    {
        csrf_check();
        $actual = $this->modelo->find($id) ?? $this->notFound('El usuario no existe.');
        [$d, $errores] = $this->validar($_POST, $id);
        if ($errores) { $this->formulario($_POST + ['id' => $id], $errores, $id, 422); return; }
        $this->modelo->actualizar($id, $d);
        if ((string)($_POST['password'] ?? '') !== '') $this->modelo->cambiarPassword($id, password_hash((string)$_POST['password'], PASSWORD_DEFAULT));
        if ($id === (int)Auth::usuario()['id']) Auth::refrescar($d + ['id' => $id]);
        $cambios = [];
        if ($actual['rol'] !== $d['rol']) $cambios[] = 'rol ' . Auth::rol($d['rol']);
        if ((int)$actual['activo'] !== $d['activo']) $cambios[] = $d['activo'] ? 'activado' : 'desactivado';
        if ((string)($_POST['password'] ?? '') !== '') $cambios[] = 'contraseña restablecida';
        $this->auditar('Usuario editado', "Usuario «{$d['usuario']}» actualizado" . ($cambios ? ': ' . implode(', ', $cambios) : '') . '.');
        flash("Usuario «{$d['usuario']}» actualizado.");
        $this->redirect('usuarios');
    }

    private function validar(array $in, ?int $id): array
    {
        $d = [
            'nombre' => mb_substr(trim((string)($in['nombre'] ?? '')), 0, 120),
            'usuario' => mb_strtolower(trim((string)($in['usuario'] ?? ''))),
            'rol' => (string)($in['rol'] ?? ''),
            'activo' => isset($in['activo']) ? 1 : 0,
        ];
        $e = [];
        if (mb_strlen($d['nombre']) < 3) $e['nombre'] = 'Escribe el nombre completo (mínimo 3 caracteres).';
        if (!preg_match('/^[a-z0-9._-]{3,60}$/', $d['usuario'])) $e['usuario'] = 'Usa de 3 a 60 caracteres: letras minúsculas, números, punto, guion o guion bajo.';
        elseif ($this->modelo->usuarioExiste($d['usuario'], $id)) $e['usuario'] = 'Ese nombre de usuario ya está en uso.';
        if (!isset(Auth::ROLES[$d['rol']])) $e['rol'] = 'Selecciona un rol válido.';

        $password = (string)($in['password'] ?? '');
        if ($id === null || $password !== '') {
            if ($msg = $this->errorPassword($password, (string)($in['confirmacion'] ?? ''))) $e['password'] = $msg;
        }

        if ($id !== null) {
            $yo = (int)Auth::usuario()['id'];
            if ($id === $yo && !$d['activo']) $e['activo'] = 'No puedes desactivar tu propia cuenta.';
            if ($id === $yo && $d['rol'] !== 'admin') $e['rol'] = 'No puedes quitarte el rol de administrador a ti mismo.';
            $eraAdminActivo = ($this->modelo->find($id)['rol'] ?? '') === 'admin';
            if ($eraAdminActivo && ($d['rol'] !== 'admin' || !$d['activo']) && $this->modelo->contarAdminsActivos($id) === 0) {
                $e['rol'] ??= 'Debe quedar al menos un administrador activo.';
            }
        }
        return [$d, $e];
    }

    private function formulario(array $u, array $errores, ?int $id, int $codigo = 200): void
    {
        http_response_code($codigo);
        $this->render('usuarios/form', ['titulo' => $id ? 'Editar usuario' : 'Nuevo usuario', 'activo' => 'usuarios', 'u' => $u, 'id' => $id, 'errores' => $errores, 'roles' => Auth::ROLES, 'permisos' => Auth::PERMISOS]);
    }

    private function auditar(string $accion, string $detalle): void
    {
        (new AuditoriaModel())->registrar($accion, $detalle, Auth::usuario()['usuario']);
    }
}
