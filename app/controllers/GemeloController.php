<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class GemeloController extends Controller
{
    use FlotaGemelo;

    public function index(): void
    {
        // Solo las pestañas de los módulos 1 a 3 que el usuario tiene asignados
        $pestanas = array_map(fn($m) => $m['nombre'], array_intersect_key(modulos_permitidos(), [1 => 1, 2 => 1, 3 => 1]));
        if (!$pestanas) {
            http_response_code(403);
            $this->render('errors/403', ['titulo' => 'Acceso restringido', 'activo' => 'gemelo', 'mensaje' => 'El gemelo digital 3D requiere tener asignado al menos uno de los módulos 01, 02 o 03. Pide acceso al administrador.']);
            return;
        }
        $vista = (int)($_GET['vista'] ?? array_key_first($pestanas));
        if (!isset($pestanas[$vista])) $vista = array_key_first($pestanas);
        $flota = puede_modulo(2) ? $this->flotaGemelo() : [];
        $this->render('gemelo/index', ['titulo' => 'Gemelo digital 3D', 'activo' => 'gemelo', 'vista' => $vista, 'pestanas' => $pestanas, 'flota3d' => $flota]);
    }
}
