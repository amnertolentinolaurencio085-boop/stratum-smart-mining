<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M02FlotaModel extends Model
{
    public const TABLE = 'm02_flota';
    public const MODULO = 2;

    public function campos(): array
    {
        return [
            'equipo' => ['label' => 'Equipo', 'tipo' => 'text', 'req' => true],
            'ruta' => ['label' => 'Ruta', 'tipo' => 'text'],
            'velocidad_km_h' => ['label' => 'Velocidad km/h', 'tipo' => 'number', 'min' => 0, 'max' => 80],
            'tiempo_de_ciclo_min' => ['label' => 'Tiempo de ciclo min', 'tipo' => 'number', 'min' => 0],
            'operador' => ['label' => 'Operador', 'tipo' => 'text'],
            'horometro' => ['label' => 'Horómetro', 'tipo' => 'number', 'unidad' => 'h', 'min' => 0],
            'combustible' => ['label' => 'Combustible', 'tipo' => 'number', 'unidad' => '%', 'min' => 0, 'max' => 100]
        ];
    }
}
