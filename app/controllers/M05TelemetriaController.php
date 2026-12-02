<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M05TelemetriaModel;

final class M05TelemetriaController extends ModuloController
{
    protected const PREFIJO = 'IOT-';
    private ?M05TelemetriaModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M05TelemetriaModel(); }
    protected function vistas(): string { return 'm05-telemetria'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Lecturas', $m->total(), ''], ['En alerta', $m->contarEstados([4]), ''], ['Equipos monitoreados', $m->distintos('equipo'), '']];
    }

    protected function reglas(array &$d, array &$e): void
    {
        if ($d['umbral_de_alerta'] !== null && (float)$d['valor'] > (float)$d['umbral_de_alerta']) $d['estado_id'] = 4;
    }

    protected function sugeridos(): array
    {
        return ['fecha_y_hora' => date('Y-m-d\TH:i')];
    }
}
