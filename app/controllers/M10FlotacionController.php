<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M10FlotacionModel;

final class M10FlotacionController extends ModuloController
{
    protected const PREFIJO = 'FL-';
    private ?M10FlotacionModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M10FlotacionModel(); }
    protected function vistas(): string { return 'm10-flotacion'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Circuitos', $m->total(), ''], ['Recuperación media', num($m->promedio('recuperacion_pct'), 1), '%'], ['pH medio', num($m->promedio('ph'), 1), '']];
    }
}
