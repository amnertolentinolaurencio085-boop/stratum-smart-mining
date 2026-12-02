<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M06MantenimientoModel;

final class M06MantenimientoController extends ModuloController
{
    protected const PREFIJO = 'OT-';
    private ?M06MantenimientoModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M06MantenimientoModel(); }
    protected function vistas(): string { return 'm06-mantenimiento'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Órdenes', $m->total(), ''], ['Prioridad alta', $m->contarValores('prioridad', ['Alta']), ''], ['Pendientes', $m->contarEstados([1, 2, 4]), '']];
    }

    protected function sugeridos(): array
    {
        return ['fecha_programada' => date('Y-m-d'), 'prioridad' => 'Media'];
    }
}
