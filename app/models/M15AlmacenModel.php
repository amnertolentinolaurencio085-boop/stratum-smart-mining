<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M15AlmacenModel extends Model
{
    public const TABLE = 'm15_almacen';
    public const MODULO = 15;

    public function campos(): array
    {
        return [
            'repuesto' => ['label' => 'Repuesto', 'tipo' => 'text', 'req' => true],
            'cantidad' => ['label' => 'Cantidad', 'tipo' => 'number', 'req' => true, 'min' => 0],
            'unidad' => ['label' => 'Unidad', 'tipo' => 'select', 'opciones' => ['unidad', 'L', 'kg', 'm', 'juego']],
            'movimiento' => ['label' => 'Movimiento', 'tipo' => 'select', 'opciones' => ['Ingreso', 'Salida', 'Ajuste', 'Transferencia'], 'req' => true],
            'numero_de_parte' => ['label' => 'Número de parte', 'tipo' => 'text'],
            'ubicacion_en_almacen' => ['label' => 'Ubicación en almacén', 'tipo' => 'text'],
            'costo_unitario' => ['label' => 'Costo unitario', 'tipo' => 'number', 'unidad' => 'USD', 'min' => 0],
            'fecha' => ['label' => 'Fecha', 'tipo' => 'date']
        ];
    }
}
