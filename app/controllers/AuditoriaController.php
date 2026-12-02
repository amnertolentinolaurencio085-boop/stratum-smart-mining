<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AuditoriaModel;

final class AuditoriaController extends Controller
{
    public function index(): void
    {
        $this->render('auditoria/index', ['titulo' => 'Auditoría de actividad', 'activo' => 'auditoria', 'rows' => (new AuditoriaModel())->recientes(100)]);
    }
}
