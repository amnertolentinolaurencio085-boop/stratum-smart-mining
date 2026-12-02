<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\AuditoriaModel;
use App\Models\UsuarioModel;

final class CuentaController extends Controller
{
    use ReglasUsuario;

    public function index(): void
    {
        $this->mostrar([]);
    }

    public function password(): void
    {
        csrf_check();
        $sesion = Auth::usuario();
        $modelo = new UsuarioModel();
        $u = $modelo->find((int)$sesion['id']);
        $actual = (string)($_POST['actual'] ?? '');
        $nueva = (string)($_POST['nueva'] ?? '');
        $errores = [];
        if (!$u || !password_verify($actual, $u['password_hash'])) $errores['actual'] = 'La contraseña actual no es correcta.';
        if ($e = $this->errorPassword($nueva, (string)($_POST['confirmacion'] ?? ''))) $errores['nueva'] = $e;
        elseif (!isset($errores['actual']) && hash_equals($actual, $nueva)) $errores['nueva'] = 'La nueva contraseña debe ser distinta de la actual.';
        if ($errores) {
            http_response_code(422);
            $this->mostrar($errores);
            return;
        }
        $modelo->cambiarPassword((int)$u['id'], password_hash($nueva, PASSWORD_DEFAULT));
        (new AuditoriaModel())->registrar('Contraseña', "{$u['nombre']} cambió su contraseña.", $u['usuario']);
        flash('Contraseña actualizada.');
        $this->redirect('cuenta');
    }

    private function mostrar(array $errores): void
    {
        $u = (new UsuarioModel())->find((int)Auth::usuario()['id']);
        $this->render('cuenta/index', ['titulo' => 'Mi cuenta', 'activo' => 'cuenta', 'cuenta' => $u, 'permisos' => Auth::PERMISOS[$u['rol']] ?? [], 'errores' => $errores]);
    }
}
