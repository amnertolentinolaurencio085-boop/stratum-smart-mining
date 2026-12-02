<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M19TrazabilidadQrModel extends Model
{
    public const TABLE = 'm19_trazabilidad_qr';
    public const MODULO = 19;

    public function campos(): array
    {
        return [
            'tipo_de_recurso' => ['label' => 'Tipo de recurso', 'tipo' => 'select', 'opciones' => ['Equipo', 'Muestra', 'Repuesto', 'Punto geotécnico', 'Personal', 'Documento'], 'req' => true],
            'codigo_de_recurso' => ['label' => 'Código de recurso', 'tipo' => 'text', 'req' => true],
            'ubicacion' => ['label' => 'Ubicación', 'tipo' => 'text'],
            'responsable_recurso' => ['label' => 'Responsable', 'tipo' => 'text'],
            'fecha_de_registro' => ['label' => 'Fecha de registro', 'tipo' => 'date']
        ];
    }
}
