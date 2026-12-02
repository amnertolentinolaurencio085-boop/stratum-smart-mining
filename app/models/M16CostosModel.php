<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M16CostosModel extends Model
{
    public const TABLE = 'm16_costos';
    public const MODULO = 16;

    public function campos(): array
    {
        return [
            'centro_de_costo' => ['label' => 'Centro de costo', 'tipo' => 'select', 'opciones' => ['Perforación', 'Voladura', 'Carguío', 'Acarreo', 'Mantenimiento', 'Servicios'], 'req' => true],
            'importe_usd' => ['label' => 'Importe USD', 'tipo' => 'number', 'req' => true, 'min' => 0],
            'toneladas' => ['label' => 'Toneladas', 'tipo' => 'number', 'min' => 0],
            'periodo' => ['label' => 'Período', 'tipo' => 'month'],
            'tipo_de_costo' => ['label' => 'Tipo de costo', 'tipo' => 'select', 'opciones' => ['Fijo', 'Variable']],
            'observacion' => ['label' => 'Observación', 'tipo' => 'textarea']
        ];
    }
}
