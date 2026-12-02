<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M08SondajesModel;

final class M08SondajesController extends ModuloController
{
    protected const PREFIJO = 'DDH-';
    private ?M08SondajesModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M08SondajesModel(); }
    protected function vistas(): string { return 'm08-sondajes'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Sondajes', $m->total(), ''], ['Metros perforados', num($m->suma('profundidad_m'), 0), 'm'], ['Con resultado', $m->contarEstados([3]), '']];
    }

    protected function sugeridos(): array
    {
        return ['tipo' => 'Diamantino', 'laboratorio' => 'Laboratorio químico interno'];
    }
}
