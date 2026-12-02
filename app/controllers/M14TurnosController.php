<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M14TurnosModel;

final class M14TurnosController extends ModuloController
{
    protected const PREFIJO = 'TUR-';
    private ?M14TurnosModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M14TurnosModel(); }
    protected function vistas(): string { return 'm14-turnos'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Turnos', $m->total(), ''], ['Responsables', $m->distintos('responsable_turno'), ''], ['Personal asignado', num($m->suma('personal_asignado'), 0), '']];
    }

    protected function sugeridos(): array
    {
        return ['fecha' => date('Y-m-d')];
    }
}
