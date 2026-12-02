<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M15AlmacenModel;

final class M15AlmacenController extends ModuloController
{
    protected const PREFIJO = 'OTR-';
    private ?M15AlmacenModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M15AlmacenModel(); }
    protected function vistas(): string { return 'm15-almacen'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Movimientos', $m->total(), ''], ['Ingresos', $m->contarValores('movimiento', ['Ingreso']), ''], ['Stock crítico', $m->contarEstados([4]), '']];
    }

    protected function sugeridos(): array
    {
        return ['fecha' => date('Y-m-d'), 'unidad' => 'unidad', 'movimiento' => 'Ingreso'];
    }
}
