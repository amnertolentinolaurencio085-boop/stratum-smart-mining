<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M11RelavesModel extends Model
{
    public const TABLE = 'm11_relaves';
    public const MODULO = 11;

    public function campos(): array
    {
        return [
            'deposito' => ['label' => 'Depósito', 'tipo' => 'text', 'req' => true],
            'nivel_m' => ['label' => 'Nivel m', 'tipo' => 'number'],
            'observacion' => ['label' => 'Observación', 'tipo' => 'textarea'],
            'revancha' => ['label' => 'Revancha', 'tipo' => 'number', 'unidad' => 'm', 'min' => 0],
            'volumen_almacenado' => ['label' => 'Volumen almacenado', 'tipo' => 'number', 'unidad' => 'm³', 'min' => 0],
            'inspector' => ['label' => 'Inspector', 'tipo' => 'text']
        ];
    }
}
