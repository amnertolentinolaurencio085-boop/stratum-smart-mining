<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M09ChancadoModel;

final class M09ChancadoController extends ModuloController
{
    protected const PREFIJO = 'CH-';
    private ?M09ChancadoModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M09ChancadoModel(); }
    protected function vistas(): string { return 'm09-chancado'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Líneas registradas', $m->total(), ''], ['Alimentación total', num($m->suma('alimentacion_t_h'), 0), 't/h'], ['Granulometría media', num($m->promedio('granulometria_mm'), 1), 'mm']];
    }
}
