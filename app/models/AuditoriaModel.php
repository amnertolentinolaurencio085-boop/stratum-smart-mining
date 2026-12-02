<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class AuditoriaModel
{
    private PDO $db;

    public function __construct() { $this->db = Database::get(); }

    public function recientes(int $limite = 100): array
    {
        return $this->db->query('SELECT a.*, m.nombre AS modulo FROM auditoria a LEFT JOIN modulos m ON m.id = a.modulo_id ORDER BY a.created_at DESC, a.id DESC LIMIT ' . max(1, $limite))->fetchAll();
    }

    public function registrar(string $accion, string $detalle, ?string $usuario): void
    {
        $this->db->prepare('INSERT INTO auditoria (modulo_id, accion, registro_id, detalle, usuario, ip) VALUES (NULL, ?, NULL, ?, ?, ?)')
            ->execute([$accion, mb_substr($detalle, 0, 200), $usuario, $_SERVER['REMOTE_ADDR'] ?? null]);
    }
}
