<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M03VoladurasModel;

final class M03VoladurasController extends ModuloController
{
    protected const PREFIJO = 'VOL-';
    private ?M03VoladurasModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M03VoladurasModel(); }
    protected function vistas(): string { return 'm03-voladuras'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        $tal = $m->sumaProducto('filas', 'columnas');
        return [['Mallas', $m->total(), ''], ['Taladros planificados', num($tal, 0), ''], ['Pendientes de disparo', $m->contarEstados([1, 2]), '']];
    }

    protected function sugeridos(): array
    {
        return ['diametro' => '251 mm', 'explosivo' => 'ANFO'];
    }
}
