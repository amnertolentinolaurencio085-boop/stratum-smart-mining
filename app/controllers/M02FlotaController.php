<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M02FlotaModel;

final class M02FlotaController extends ModuloController
{
    protected const PREFIJO = 'CAT-';
    private ?M02FlotaModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M02FlotaModel(); }
    protected function vistas(): string { return 'm02-flota'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Equipos', $m->total(), ''], ['Operativos', $m->contarEstados([1]), ''], ['Velocidad media', num($m->promedio('velocidad_km_h'), 1), 'km/h']];
    }

    protected function reglas(array &$d, array &$e): void
    {
        if ((float)($d['velocidad_km_h'] ?? 0) > 0 && $d['estado_id'] === 5) $e['velocidad_km_h'] = 'Un equipo inactivo no puede registrar velocidad.';
    }

    protected function sugeridos(): array
    {
        return ['ruta' => 'Banco norte → Chancadora'];
    }
}
