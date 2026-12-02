<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M01TopografiaModel extends Model
{
    public const TABLE = 'm01_topografia';
    public const MODULO = 1;

    public function campos(): array
    {
        return [
            'banco' => ['label' => 'Banco', 'tipo' => 'text', 'req' => true],
            'turno' => ['label' => 'Turno', 'tipo' => 'select', 'opciones' => ['Día', 'Noche']],
            'toneladas' => ['label' => 'Toneladas', 'tipo' => 'number', 'unidad' => 't', 'min' => 0],
            'fecha' => ['label' => 'Fecha', 'tipo' => 'date'],
            'tipo_de_material' => ['label' => 'Tipo de material', 'tipo' => 'select', 'opciones' => ['Mineral', 'Mineral de baja ley', 'Estéril']],
            'equipo_de_carguio' => ['label' => 'Equipo de carguío', 'tipo' => 'text'],
            'densidad' => ['label' => 'Densidad', 'tipo' => 'number', 'unidad' => 't/m³', 'min' => 0, 'max' => 5]
        ];
    }
}
