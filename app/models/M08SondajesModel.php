<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M08SondajesModel extends Model
{
    public const TABLE = 'm08_sondajes';
    public const MODULO = 8;

    public function campos(): array
    {
        return [
            'sondaje' => ['label' => 'Sondaje', 'tipo' => 'text', 'req' => true],
            'profundidad_m' => ['label' => 'Profundidad m', 'tipo' => 'number', 'min' => 0, 'max' => 3000],
            'codigo_muestra' => ['label' => 'Código muestra', 'tipo' => 'text'],
            'resultado' => ['label' => 'Resultado', 'tipo' => 'text'],
            'tipo' => ['label' => 'Tipo', 'tipo' => 'select', 'opciones' => ['Diamantino', 'Aire reverso']],
            'azimut' => ['label' => 'Azimut', 'tipo' => 'number', 'unidad' => '°', 'min' => 0, 'max' => 360],
            'inclinacion' => ['label' => 'Inclinación', 'tipo' => 'number', 'unidad' => '°', 'min' => -90, 'max' => 90],
            'laboratorio' => ['label' => 'Laboratorio', 'tipo' => 'text']
        ];
    }
}
