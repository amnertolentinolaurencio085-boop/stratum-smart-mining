<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M18ImpresionModel;

final class M18ImpresionController extends ModuloController
{
    protected const PREFIJO = 'ETQ-';
    private ?M18ImpresionModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M18ImpresionModel(); }
    protected function vistas(): string { return 'm18-impresion'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Trabajos', $m->total(), ''], ['Etiquetas totales', num($m->suma('cantidad'), 0), ''], ['Pendientes', $m->contarEstados([1, 2]), '']];
    }

    protected function sugeridos(): array
    {
        return ['fecha' => date('Y-m-d'), 'formato' => '100 × 50 mm', 'cantidad' => '1'];
    }
}
