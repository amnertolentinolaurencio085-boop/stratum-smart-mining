<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M14TurnosModel extends Model
{
    public const TABLE = 'm14_turnos';
    public const MODULO = 14;

    public function campos(): array
    {
        return [
            'responsable_turno' => ['label' => 'Responsable', 'tipo' => 'text', 'req' => true],
            'turno' => ['label' => 'Turno', 'tipo' => 'select', 'opciones' => ['Día 07:00-19:00', 'Noche 19:00-07:00', 'Descanso']],
            'fecha' => ['label' => 'Fecha', 'tipo' => 'date', 'req' => true],
            'guardia' => ['label' => 'Guardia', 'tipo' => 'select', 'opciones' => ['A', 'B', 'C', 'D']],
            'cargo' => ['label' => 'Cargo', 'tipo' => 'text'],
            'personal_asignado' => ['label' => 'Personal asignado', 'tipo' => 'number', 'min' => 0, 'step' => 1],
            'area' => ['label' => 'Área', 'tipo' => 'text']
        ];
    }
}
