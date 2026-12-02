<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M17DocumentosModel;

final class M17DocumentosController extends ModuloController
{
    protected const PREFIJO = 'DOC-';
    private ?M17DocumentosModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M17DocumentosModel(); }
    protected function vistas(): string { return 'm17-documentos'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Documentos', $m->total(), ''], ['Aprobados', $m->contarEstados([3]), ''], ['En revisión', $m->contarEstados([2]), '']];
    }

    protected function sugeridos(): array
    {
        return ['fecha_de_emision' => date('Y-m-d'), 'version' => '1'];
    }
}
