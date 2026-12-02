<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Model;
use App\Core\ModuloController;
use App\Models\M12HseqModel;

final class M12HseqController extends ModuloController
{
    protected const PREFIJO = 'HSEQ-';
    private ?M12HseqModel $model = null;

    protected function modelo(): Model { return $this->model ??= new M12HseqModel(); }
    protected function vistas(): string { return 'm12-hseq'; }

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Eventos', $m->total(), ''], ['Severidad alta o crítica', $m->contarValores('severidad', ['Alta', 'Crítica']), ''], ['Abiertos', $m->total() - $m->contarEstados([3]), '']];
    }

    protected function reglas(array &$d, array &$e): void
    {
        if (in_array($d['severidad'], ['Alta', 'Crítica'], true) && $d['accion_correctiva'] === null) $e['accion_correctiva'] = 'Los eventos de severidad alta o crítica requieren una acción correctiva.';
    }

    protected function sugeridos(): array
    {
        return ['fecha_del_evento' => date('Y-m-d'), 'tipo_de_evento' => 'Incidente'];
    }
}
