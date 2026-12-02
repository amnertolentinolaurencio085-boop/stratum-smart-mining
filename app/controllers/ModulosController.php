<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class ModulosController extends Controller
{
    public function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $items = [];
        foreach (modulos_permitidos() as $id => $m) {
            if ($q !== '' && mb_stripos($m['nombre'] . ' ' . $m['descripcion'], $q) === false) continue;
            $class = 'App\\Models\\' . str_replace('Controller', 'Model', $m['controller']);
            $items[$id] = $m + ['total' => (new $class())->total()];
        }
        $this->render('modulos/index', ['titulo' => 'Todos los módulos', 'activo' => 'modulos', 'items' => $items, 'q' => $q]);
    }

    public function flota(): void { $this->redirect('modulos/2'); }
    public function despacho(): void { $this->redirect('modulos/4'); }
    public function mantenimiento(): void { $this->redirect('modulos/6'); }
}
