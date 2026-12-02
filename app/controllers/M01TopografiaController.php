<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M01TopografiaModel;

final class M01TopografiaController extends ModuloController
{
    protected const PREFIJO = 'BAN-';
    private ?M01TopografiaModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M01TopografiaModel(); }
    protected function vistas(): string { return 'm01-topografia'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        $t = $m->suma('toneladas');
        return [['Tonelaje registrado', num($t, 0), 't'], ['Bancos en operación', $m->contarEstados([1, 2]), ''], ['Promedio por banco', num($t / max(1, $m->total()), 0), 't']];
    }

    protected function sugeridos(): array
    {
        return ['fecha' => date('Y-m-d'), 'turno' => ((int)date('G') >= 7 && (int)date('G') < 19) ? 'Día' : 'Noche'];
    }
}
