<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M04DespachoModel;

final class M04DespachoController extends ModuloController
{
    protected const PREFIJO = 'DSP-';
    private ?M04DespachoModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M04DespachoModel(); }
    protected function vistas(): string { return 'm04-despacho'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Despachos', $m->total(), ''], ['Carga total', num($m->suma('carga_t'), 0), 't'], ['En curso', $m->contarEstados([1, 2]), '']];
    }

    protected function reglas(array &$d, array &$e): void
    {
        if ($d['origen'] !== null && $d['origen'] === $d['destino']) $e['destino'] = 'El origen y el destino deben ser distintos.';
    }

    protected function sugeridos(): array
    {
        return ['prioridad' => 'Media', 'material' => 'Mineral'];
    }
}
