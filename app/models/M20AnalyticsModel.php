<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class M20AnalyticsModel extends Model
{
    public const TABLE = 'm20_analytics';
    public const MODULO = 20;

    public function campos(): array
    {
        return [
            'indicador' => ['label' => 'Indicador', 'tipo' => 'text', 'req' => true],
            'valor' => ['label' => 'Valor', 'tipo' => 'text', 'req' => true],
            'periodo' => ['label' => 'Período', 'tipo' => 'text'],
            'meta' => ['label' => 'Meta', 'tipo' => 'text'],
            'unidad' => ['label' => 'Unidad', 'tipo' => 'text'],
            'tendencia' => ['label' => 'Tendencia', 'tipo' => 'select', 'opciones' => ['Mejora', 'Estable', 'Empeora']],
            'fuente' => ['label' => 'Fuente', 'tipo' => 'text']
        ];
    }
}
