<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M13GeotecniaModel;

final class M13GeotecniaController extends ModuloController
{
    protected const PREFIJO = 'GEO-';
    private ?M13GeotecniaModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M13GeotecniaModel(); }
    protected function vistas(): string { return 'm13-geotecnia'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Puntos de control', $m->total(), ''], ['Desplazamiento máximo', num($m->maximo('desplazamiento_mm'), 1), 'mm'], ['En alerta', $m->contarEstados([4]), '']];
    }

    protected function reglas(array &$d, array &$e): void
    {
        if (in_array($d['nivel_de_alerta'], ['Naranja', 'Rojo'], true)) $d['estado_id'] = 4;
    }

    protected function sugeridos(): array
    {
        return ['fecha_de_lectura' => date('Y-m-d'), 'nivel_de_alerta' => 'Verde'];
    }
}
