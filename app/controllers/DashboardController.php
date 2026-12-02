<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\M01TopografiaModel;
use App\Models\M02FlotaModel;
use App\Models\M04DespachoModel;
use App\Models\M05TelemetriaModel;
use App\Models\M06MantenimientoModel;
use App\Models\M12HseqModel;
use App\Models\M16CostosModel;

final class DashboardController extends Controller
{
    use FlotaGemelo;

    public function index(): void
    {
        $bancos = new M01TopografiaModel();
        $flota = new M02FlotaModel();
        $despachos = new M04DespachoModel();

        $tonelaje = $bancos->suma('toneladas');
        $equipos = $flota->total();
        $operativos = $flota->contarEstados([1]);
        $costoTotal = (new M16CostosModel())->suma('importe_usd');

        $alertas = [];
        foreach ([[new M05TelemetriaModel(), 5, 'activity', 'sensor'], [new M06MantenimientoModel(), 6, 'wrench', 'intervencion'], [new M12HseqModel(), 12, 'shield', 'severidad']] as [$modelo, $id, $ico, $campo]) {
            foreach ($modelo->all('', 4, 3) as $r) $alertas[] = ['id' => $id, 'icono' => $ico, 'r' => $r, 'detalle' => $r[$campo] ?? ''];
        }

        $this->render('dashboard/index', [
            'titulo' => 'Centro de operaciones', 'activo' => 'dashboard',
            'stats' => [
                ['Tonelaje registrado', num($tonelaje, 0), 't', 'mountain', $bancos->total() . ' bancos registrados'],
                ['Flota operativa', $operativos . ' <small>/ ' . $equipos . '</small>', 'equipos', 'truck', $equipos ? num($operativos / $equipos * 100, 1) . '% de la flota' : 'Sin equipos'],
                ['Despachos activos', $despachos->contarEstados([1, 2]), 'asignaciones', 'route', 'En estado operativo o en proceso'],
                ['Costo por tonelada', $tonelaje ? '$ ' . num($costoTotal / $tonelaje, 2) : '—', 'USD/t', 'coins', 'Costos (m16) sobre tonelaje (m1)'],
            ],
            'alertas' => array_slice($alertas, 0, 4),
            'flota' => $flota->all('', 0, 5),
            'bancos' => $bancos->all('', 0, 6),
            'tonelaje' => $tonelaje,
            'flota3d' => $this->flotaGemelo(),
        ]);
    }
}
