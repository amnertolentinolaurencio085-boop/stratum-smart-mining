<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M18ImpresionModel extends Model
{
    public const TABLE = 'm18_impresion';
    public const MODULO = 18;

    public function campos(): array
    {
        return [
            'recurso' => ['label' => 'Recurso', 'tipo' => 'text', 'req' => true],
            'codigo_de_etiqueta' => ['label' => 'Código de etiqueta', 'tipo' => 'text', 'req' => true],
            'cantidad' => ['label' => 'Cantidad', 'tipo' => 'number', 'min' => 1, 'step' => 1],
            'formato' => ['label' => 'Formato', 'tipo' => 'select', 'opciones' => ['100 × 50 mm', '80 mm (ticket)', '50 × 25 mm']],
            'impresora' => ['label' => 'Impresora', 'tipo' => 'text'],
            'fecha' => ['label' => 'Fecha', 'tipo' => 'date']
        ];
    }
}
