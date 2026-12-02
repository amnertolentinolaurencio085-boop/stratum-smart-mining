<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class ReportesController extends Controller
{
    private const REPORTES = [
        ['Tonelaje movido por banco y turno', 1], ['Desviación de rutas y velocidad de flota', 2], ['Balance metalúrgico diario de planta', 9],
        ['HSEQ: incidentes e investigaciones', 12], ['Eficiencia energética y consumo de diésel', 5], ['Disponibilidad física y utilización de flota', 6],
        ['Desgaste y reencauchado de neumáticos OTR', 15], ['Costo por tonelada extraída', 16], ['Despacho y tiempos de ciclo camión-pala', 4], ['Ensayos geotécnicos de laboratorio', 13],
    ];

    public function index(): void
    {
        $catalogo = modulos();
        $visibles = array_filter(self::REPORTES, fn($r) => puede_modulo($r[1]));
        $reportes = array_map(fn($r) => ['nombre' => $r[0], 'modulo' => $r[1], 'fuente' => $catalogo[$r[1]]['nombre'], 'tabla' => $catalogo[$r[1]]['tabla']], array_values($visibles));
        $this->render('reportes/index', ['titulo' => 'Reportes y documentos', 'activo' => 'reportes', 'reportes' => $reportes]);
    }
}
