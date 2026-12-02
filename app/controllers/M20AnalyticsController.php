<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M20AnalyticsModel;

final class M20AnalyticsController extends ModuloController
{
    protected const PREFIJO = 'KPI-';
    private ?M20AnalyticsModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M20AnalyticsModel(); }
    protected function vistas(): string { return 'm20-analytics'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Indicadores', $m->total(), ''], ['En alerta', $m->contarEstados([4]), ''], ['Períodos', $m->distintos('periodo'), '']];
    }
}
