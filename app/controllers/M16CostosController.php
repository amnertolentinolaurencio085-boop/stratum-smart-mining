<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M16CostosModel;

final class M16CostosController extends ModuloController
{
    protected const PREFIJO = 'CC-';
    private ?M16CostosModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M16CostosModel(); }
    protected function vistas(): string { return 'm16-costos'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        $c = $m->suma('importe_usd');
        $t = (new \App\Models\M01TopografiaModel())->suma('toneladas');
        return [['Costo total', num($c, 0), 'USD'], ['Tonelaje del período (m1)', num($t, 0), 't'], ['Costo por tonelada', $t ? num($c / $t, 2) : '—', 'USD/t']];
    }

    protected function sugeridos(): array
    {
        return ['periodo' => date('Y-m'), 'tipo_de_costo' => 'Variable'];
    }
}
