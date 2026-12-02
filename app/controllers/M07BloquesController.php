<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M07BloquesModel;

final class M07BloquesController extends ModuloController
{
    protected const PREFIJO = 'BLK-';
    private ?M07BloquesModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M07BloquesModel(); }
    protected function vistas(): string { return 'm07-bloques'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        $v = $m->suma('volumen_m3');
        $lv = $m->sumaProducto('ley_pct', 'volumen_m3');
        return [['Bloques', $m->total(), ''], ['Ley media ponderada', num($v ? $lv / $v : 0, 2), '%'], ['Volumen total', num($v, 0), 'm³']];
    }

    protected function sugeridos(): array
    {
        return ['clasificacion' => 'Indicado', 'densidad' => '2.7'];
    }
}
