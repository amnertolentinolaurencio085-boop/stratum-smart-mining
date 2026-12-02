<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M03VoladurasModel extends Model
{
    public const TABLE = 'm03_voladuras';
    public const MODULO = 3;

    public function campos(): array
    {
        return [
            'banco' => ['label' => 'Banco', 'tipo' => 'text', 'req' => true],
            'filas' => ['label' => 'Filas', 'tipo' => 'number', 'min' => 1, 'max' => 100, 'step' => 1],
            'columnas' => ['label' => 'Columnas', 'tipo' => 'number', 'min' => 1, 'max' => 100, 'step' => 1],
            'espaciado_m' => ['label' => 'Espaciado m', 'tipo' => 'number', 'min' => 0],
            'burden' => ['label' => 'Burden', 'tipo' => 'number', 'unidad' => 'm', 'min' => 0],
            'profundidad_de_taladro' => ['label' => 'Profundidad de taladro', 'tipo' => 'number', 'unidad' => 'm', 'min' => 0],
            'diametro' => ['label' => 'Diámetro', 'tipo' => 'select', 'opciones' => ['165 mm', '251 mm', '311 mm']],
            'explosivo' => ['label' => 'Explosivo', 'tipo' => 'select', 'opciones' => ['ANFO', 'Emulsión', 'ANFO pesado']],
            'fecha_de_disparo' => ['label' => 'Fecha de disparo', 'tipo' => 'date']
        ];
    }
}
