<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M04DespachoModel extends Model
{
    public const TABLE = 'm04_despacho';
    public const MODULO = 4;

    public function campos(): array
    {
        return [
            'equipo' => ['label' => 'Equipo', 'tipo' => 'text', 'req' => true],
            'origen' => ['label' => 'Origen', 'tipo' => 'text', 'req' => true],
            'destino' => ['label' => 'Destino', 'tipo' => 'text', 'req' => true],
            'carga_t' => ['label' => 'Carga t', 'tipo' => 'number', 'min' => 0, 'max' => 400],
            'material' => ['label' => 'Material', 'tipo' => 'select', 'opciones' => ['Mineral', 'Mineral de baja ley', 'Estéril']],
            'hora_de_salida' => ['label' => 'Hora de salida', 'tipo' => 'time'],
            'prioridad' => ['label' => 'Prioridad', 'tipo' => 'select', 'opciones' => ['Alta', 'Media', 'Baja']]
        ];
    }
}
