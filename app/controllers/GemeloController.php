<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class GemeloController extends Controller
{
    use FlotaGemelo;

    public function index(): void
    {
        $vista = (int)($_GET['vista'] ?? 1);
        if ($vista < 1 || $vista > 3) $vista = 1;
        $pestanas = array_map(fn($m) => $m['nombre'], array_intersect_key(modulos(), [1 => 1, 2 => 1, 3 => 1]));
        $this->render('gemelo/index', ['titulo' => 'Gemelo digital 3D', 'activo' => 'gemelo', 'vista' => $vista, 'pestanas' => $pestanas, 'flota3d' => $this->flotaGemelo()]);
    }
}
