<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M06MantenimientoModel extends Model
{
    public const TABLE = 'm06_mantenimiento';
    public const MODULO = 6;

    public function campos(): array
    {
        return [
            'equipo' => ['label' => 'Equipo', 'tipo' => 'text', 'req' => true],
            'intervencion' => ['label' => 'Intervención', 'tipo' => 'select', 'opciones' => ['Preventivo', 'Correctivo', 'Predictivo', 'Inspección', 'Cambio de neumáticos', 'Calibración'], 'req' => true],
            'fecha_programada' => ['label' => 'Fecha programada', 'tipo' => 'date'],
            'prioridad' => ['label' => 'Prioridad', 'tipo' => 'select', 'opciones' => ['Alta', 'Media', 'Baja']],
            'horas_estimadas' => ['label' => 'Horas estimadas', 'tipo' => 'number', 'unidad' => 'h', 'min' => 0],
            'tecnico_responsable' => ['label' => 'Técnico responsable', 'tipo' => 'text']
        ];
    }
}
