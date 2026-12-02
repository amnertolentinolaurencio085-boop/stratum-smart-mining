<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M17DocumentosModel extends Model
{
    public const TABLE = 'm17_documentos';
    public const MODULO = 17;

    public function campos(): array
    {
        return [
            'tipo_de_documento' => ['label' => 'Tipo de documento', 'tipo' => 'select', 'opciones' => ['Informe de producción', 'Reporte HSEQ', 'Balance metalúrgico', 'Acta de voladura', 'Plan de mantenimiento', 'Otro'], 'req' => true],
            'observacion' => ['label' => 'Observación', 'tipo' => 'textarea'],
            'fecha_de_emision' => ['label' => 'Fecha de emisión', 'tipo' => 'date'],
            'elaborado_por' => ['label' => 'Elaborado por', 'tipo' => 'text'],
            'aprobado_por' => ['label' => 'Aprobado por', 'tipo' => 'text'],
            'version' => ['label' => 'Versión', 'tipo' => 'number', 'min' => 1, 'step' => 1]
        ];
    }
}
