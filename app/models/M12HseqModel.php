<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M12HseqModel extends Model
{
    public const TABLE = 'm12_hseq';
    public const MODULO = 12;

    public function campos(): array
    {
        return [
            'ubicacion' => ['label' => 'Ubicación', 'tipo' => 'text', 'req' => true],
            'severidad' => ['label' => 'Severidad', 'tipo' => 'select', 'opciones' => ['Baja', 'Media', 'Alta', 'Crítica'], 'req' => true],
            'accion_correctiva' => ['label' => 'Acción correctiva', 'tipo' => 'textarea'],
            'tipo_de_evento' => ['label' => 'Tipo de evento', 'tipo' => 'select', 'opciones' => ['Incidente', 'Casi accidente', 'Accidente', 'Ambiental', 'Inspección']],
            'fecha_del_evento' => ['label' => 'Fecha del evento', 'tipo' => 'date'],
            'responsable_accion' => ['label' => 'Responsable', 'tipo' => 'text'],
            'personas_involucradas' => ['label' => 'Personas involucradas', 'tipo' => 'number', 'min' => 0, 'step' => 1]
        ];
    }
}
