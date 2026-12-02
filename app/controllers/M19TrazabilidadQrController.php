<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M19TrazabilidadQrModel;

final class M19TrazabilidadQrController extends ModuloController
{
    protected const PREFIJO = 'QR-';
    private ?M19TrazabilidadQrModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M19TrazabilidadQrModel(); }
    protected function vistas(): string { return 'm19-trazabilidad-qr'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Recursos con QR', $m->total(), ''], ['Tipos de recurso', $m->distintos('tipo_de_recurso'), ''], ['Activos', $m->contarEstados([1]), '']];
    }

    protected function sugeridos(): array
    {
        return ['fecha_de_registro' => date('Y-m-d')];
    }
}
