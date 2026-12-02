<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M10FlotacionModel extends Model
{
    public const TABLE = 'm10_flotacion';
    public const MODULO = 10;

    public function campos(): array
    {
        return [
            'celda' => ['label' => 'Celda', 'tipo' => 'text', 'req' => true],
            'recuperacion_pct' => ['label' => 'Recuperación %', 'tipo' => 'number', 'min' => 0, 'max' => 100],
            'ph' => ['label' => 'pH', 'tipo' => 'number', 'min' => 0, 'max' => 14],
            'ley_de_cabeza' => ['label' => 'Ley de cabeza', 'tipo' => 'number', 'unidad' => '%', 'min' => 0, 'max' => 100],
            'ley_de_concentrado' => ['label' => 'Ley de concentrado', 'tipo' => 'number', 'unidad' => '%', 'min' => 0, 'max' => 100],
            'flujo' => ['label' => 'Flujo', 'tipo' => 'number', 'unidad' => 'm³/h', 'min' => 0]
        ];
    }
}
