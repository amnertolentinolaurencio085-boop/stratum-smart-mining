<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M09ChancadoModel extends Model
{
    public const TABLE = 'm09_chancado';
    public const MODULO = 9;

    public function campos(): array
    {
        return [
            'planta' => ['label' => 'Planta', 'tipo' => 'select', 'opciones' => ['Chancadora primaria', 'Chancadora secundaria', 'Chancadora terciaria'], 'req' => true],
            'alimentacion_t_h' => ['label' => 'Alimentación t/h', 'tipo' => 'number', 'min' => 0, 'max' => 10000],
            'granulometria_mm' => ['label' => 'Granulometría mm', 'tipo' => 'number', 'min' => 0],
            'horas_operativas' => ['label' => 'Horas operativas', 'tipo' => 'number', 'unidad' => 'h', 'min' => 0, 'max' => 24],
            'consumo_de_energia' => ['label' => 'Consumo de energía', 'tipo' => 'number', 'unidad' => 'kWh', 'min' => 0],
            'disponibilidad' => ['label' => 'Disponibilidad', 'tipo' => 'number', 'unidad' => '%', 'min' => 0, 'max' => 100]
        ];
    }
}
