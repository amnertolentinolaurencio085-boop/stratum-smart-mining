<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M13GeotecniaModel extends Model
{
    public const TABLE = 'm13_geotecnia';
    public const MODULO = 13;

    public function campos(): array
    {
        return [
            'punto_de_control' => ['label' => 'Punto de control', 'tipo' => 'text', 'req' => true],
            'desplazamiento_mm' => ['label' => 'Desplazamiento mm', 'tipo' => 'number'],
            'observacion' => ['label' => 'Observación', 'tipo' => 'textarea'],
            'velocidad' => ['label' => 'Velocidad', 'tipo' => 'number', 'unidad' => 'mm/día'],
            'instrumento' => ['label' => 'Instrumento', 'tipo' => 'select', 'opciones' => ['Prisma', 'Radar', 'Inclinómetro', 'Extensómetro', 'Inspección visual']],
            'nivel_de_alerta' => ['label' => 'Nivel de alerta', 'tipo' => 'select', 'opciones' => ['Verde', 'Amarillo', 'Naranja', 'Rojo']],
            'fecha_de_lectura' => ['label' => 'Fecha de lectura', 'tipo' => 'date']
        ];
    }
}
