<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class UsuarioModel
{
    private PDO $db;

    public function __construct() { $this->db = Database::get(); }

    public function all(): array
    {
        return $this->db->query('SELECT id, nombre, usuario, rol, activo, ultimo_acceso, created_at FROM usuarios ORDER BY activo DESC, rol, nombre')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM usuarios WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function buscarPorUsuario(string $usuario): ?array
    {
        $st = $this->db->prepare('SELECT * FROM usuarios WHERE usuario = ?');
        $st->execute([$usuario]);
        return $st->fetch() ?: null;
    }

    public function usuarioExiste(string $usuario, ?int $excepto = null): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM usuarios WHERE usuario = ? AND id <> ?');
        $st->execute([$usuario, $excepto ?? 0]);
        return (int)$st->fetchColumn() > 0;
    }

    public function contarAdminsActivos(?int $excepto = null): int
    {
        $st = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin' AND activo = 1 AND id <> ?");
        $st->execute([$excepto ?? 0]);
        return (int)$st->fetchColumn();
    }

    public function crear(array $d): int
    {
        $st = $this->db->prepare('INSERT INTO usuarios (nombre, usuario, password_hash, rol, activo) VALUES (?, ?, ?, ?, ?)');
        $st->execute([$d['nombre'], $d['usuario'], $d['password_hash'], $d['rol'], $d['activo']]);
        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        $st = $this->db->prepare('UPDATE usuarios SET nombre = ?, usuario = ?, rol = ?, activo = ? WHERE id = ?');
        $st->execute([$d['nombre'], $d['usuario'], $d['rol'], $d['activo'], $id]);
    }

    /** Ids de los módulos asignados a un usuario. */
    public function modulosAsignados(int $id): array
    {
        $st = $this->db->prepare('SELECT modulo_id FROM usuario_modulos WHERE usuario_id = ? ORDER BY modulo_id');
        $st->execute([$id]);
        return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    }

    /** Reemplaza la asignación de módulos de un usuario. */
    public function asignarModulos(int $id, array $modulos): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM usuario_modulos WHERE usuario_id = ?')->execute([$id]);
            $st = $this->db->prepare('INSERT INTO usuario_modulos (usuario_id, modulo_id) VALUES (?, ?)');
            foreach ($modulos as $m) $st->execute([$id, (int)$m]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Cantidad de módulos asignados por usuario: [usuario_id => total]. */
    public function conteoModulos(): array
    {
        $r = [];
        foreach ($this->db->query('SELECT usuario_id, COUNT(*) AS n FROM usuario_modulos GROUP BY usuario_id') as $f) $r[(int)$f['usuario_id']] = (int)$f['n'];
        return $r;
    }

    public function cambiarPassword(int $id, string $hash): void
    {
        $this->db->prepare('UPDATE usuarios SET password_hash = ?, intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?')->execute([$hash, $id]);
    }

    public function registrarAcceso(int $id): void
    {
        $this->db->prepare('UPDATE usuarios SET ultimo_acceso = NOW(), intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?')->execute([$id]);
    }

    public function registrarFallo(int $id): int
    {
        $this->db->prepare('UPDATE usuarios SET intentos_fallidos = intentos_fallidos + 1 WHERE id = ?')->execute([$id]);
        return (int)($this->find($id)['intentos_fallidos'] ?? 0);
    }

    public function bloquear(int $id, int $minutos): void
    {
        $this->db->prepare('UPDATE usuarios SET bloqueado_hasta = DATE_ADD(NOW(), INTERVAL ? MINUTE), intentos_fallidos = 0 WHERE id = ?')->execute([$minutos, $id]);
    }

    public function bloqueadoHasta(int $id): ?string
    {
        $st = $this->db->prepare('SELECT bloqueado_hasta FROM usuarios WHERE id = ? AND bloqueado_hasta > NOW()');
        $st->execute([$id]);
        return $st->fetchColumn() ?: null;
    }
}
