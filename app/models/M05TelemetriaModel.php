<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M05TelemetriaModel extends Model
{
    public const TABLE = 'm05_telemetria';
    public const MODULO = 5;

    public function campos(): array
    {
        return [
            'equipo' => ['label' => 'Equipo', 'tipo' => 'text', 'req' => true],
            'sensor' => ['label' => 'Sensor', 'tipo' => 'select', 'opciones' => ['Temperatura', 'Combustible', 'Presión neumático', 'Consumo', 'Vibración', 'Carga útil', 'Otro'], 'req' => true],
            'valor' => ['label' => 'Valor', 'tipo' => 'number', 'req' => true],
            'unidad' => ['label' => 'Unidad', 'tipo' => 'text'],
            'fecha_y_hora' => ['label' => 'Fecha y hora', 'tipo' => 'datetime'],
            'umbral_de_alerta' => ['label' => 'Umbral de alerta', 'tipo' => 'number']
        ];
    }
}
