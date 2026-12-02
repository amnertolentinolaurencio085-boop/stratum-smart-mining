<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M07BloquesModel extends Model
{
    public const TABLE = 'm07_bloques';
    public const MODULO = 7;

    public function campos(): array
    {
        return [
            'bloque' => ['label' => 'Bloque', 'tipo' => 'text', 'req' => true],
            'ley_pct' => ['label' => 'Ley %', 'tipo' => 'number', 'min' => 0, 'max' => 100],
            'volumen_m3' => ['label' => 'Volumen m³', 'tipo' => 'number', 'min' => 0],
            'densidad' => ['label' => 'Densidad', 'tipo' => 'number', 'unidad' => 't/m³', 'min' => 0, 'max' => 5],
            'clasificacion' => ['label' => 'Clasificación', 'tipo' => 'select', 'opciones' => ['Medido', 'Indicado', 'Inferido']],
            'litologia' => ['label' => 'Litología', 'tipo' => 'text']
        ];
    }
}
