<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\M02FlotaModel;

trait FlotaGemelo
{
    private function flotaGemelo(): array
    {
        $num = fn($v) => $v === null || $v === '' ? null : (float)$v;
        $filas = (new M02FlotaModel())->all('', 0, 24);
        usort($filas, fn($a, $b) => (int)$a['id'] <=> (int)$b['id']);
        return array_map(fn(array $r) => [
            'id' => (int)$r['id'],
            'codigo' => $r['codigo'],
            'equipo' => $r['equipo'],
            'descripcion' => $r['descripcion'],
            'estado_id' => (int)$r['estado_id'],
            'estado' => $r['estado'],
            'ruta' => $r['ruta'],
            'velocidad' => $num($r['velocidad_km_h']),
            'ciclo' => $num($r['tiempo_de_ciclo_min']),
            'operador' => $r['operador'],
            'horometro' => $num($r['horometro']),
            'combustible' => $num($r['combustible']),
            'responsable' => $r['responsable'],
            'actualizado' => $r['updated_at'] ?? $r['created_at'],
        ], $filas);
    }
}
