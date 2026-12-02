<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M11RelavesModel;

final class M11RelavesController extends ModuloController
{
    protected const PREFIJO = 'REL-';
    private ?M11RelavesModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M11RelavesModel(); }
    protected function vistas(): string { return 'm11-relaves'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Puntos inspeccionados', $m->total(), ''], ['Nivel máximo', num($m->maximo('nivel_m'), 1), 'm'], ['En alerta', $m->contarEstados([4]), '']];
    }

    protected function reglas(array &$d, array &$e): void
    {
        if ($d['revancha'] !== null && (float)$d['revancha'] < 2) $d['estado_id'] = 4;
    }
}
