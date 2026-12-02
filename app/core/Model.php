<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

abstract class Model
{
    public const TABLE = '';
    public const MODULO = 0;

    protected PDO $db;
    public static ?string $autor = null;

    public function __construct() { $this->db = Database::get(); }

    abstract public function campos(): array;

    public function all(string $q = '', int $estado = 0, int $limit = 1000): array
    {
        [$where, $p] = $this->filtros($q, $estado);
        $st = $this->db->prepare('SELECT r.*, e.nombre AS estado FROM ' . static::TABLE . " r JOIN estados e ON e.id = r.estado_id $where ORDER BY r.created_at DESC, r.id DESC LIMIT " . (int)$limit);
        $st->execute($p);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT r.*, e.nombre AS estado FROM ' . static::TABLE . ' r JOIN estados e ON e.id = r.estado_id WHERE r.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    private function filtros(string $q, int $estado): array
    {
        $w = []; $p = [];
        if ($q !== '') {
            $cols = array_merge(['r.codigo', 'r.descripcion', 'r.responsable'], array_map(fn($c) => "r.`$c`", array_keys($this->campos())));
            $w[] = 'CONCAT_WS(\' \', ' . implode(', ', $cols) . ') LIKE ?';
            $p[] = '%' . $q . '%';
        }
        if ($estado > 0) { $w[] = 'r.estado_id = ?'; $p[] = $estado; }
        return [$w ? 'WHERE ' . implode(' AND ', $w) : '', $p];
    }

    public function estados(): array { return $this->db->query('SELECT id, nombre FROM estados ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR); }

    public function codigoExiste(string $codigo, ?int $exceptoId = null): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM ' . static::TABLE . ' WHERE codigo = ? AND id <> ?');
        $st->execute([$codigo, $exceptoId ?? 0]);
        return (bool)$st->fetchColumn();
    }

    public function codigosConPrefijo(string $prefijo): array
    {
        $st = $this->db->prepare('SELECT codigo FROM ' . static::TABLE . ' WHERE codigo LIKE ?');
        $st->execute([$prefijo . '%']);
        return $st->fetchAll(PDO::FETCH_COLUMN);
    }

    public function configuraciones(): array
    {
        $st = $this->db->prepare('SELECT * FROM configuraciones WHERE modulo_id = ? ORDER BY parametro, version DESC');
        $st->execute([static::MODULO]);
        return $st->fetchAll();
    }

    protected function scalar(string $sql, array $p = []): mixed { $st = $this->db->prepare($sql); $st->execute($p); return $st->fetchColumn(); }
    public function total(): int { return (int)$this->scalar('SELECT COUNT(*) FROM ' . static::TABLE); }
    public function contarEstados(array $ids): int { return (int)$this->scalar('SELECT COUNT(*) FROM ' . static::TABLE . ' WHERE estado_id IN (' . implode(',', array_map('intval', $ids)) . ')'); }
    public function contarValores(string $col, array $valores): int
    {
        $this->columna($col);
        return (int)$this->scalar('SELECT COUNT(*) FROM ' . static::TABLE . " WHERE `$col` IN (" . implode(',', array_fill(0, count($valores), '?')) . ')', $valores);
    }
    public function suma(string $col): float { $this->columna($col); return (float)$this->scalar("SELECT COALESCE(SUM(`$col`), 0) FROM " . static::TABLE); }
    public function promedio(string $col): float { $this->columna($col); return (float)$this->scalar("SELECT COALESCE(AVG(NULLIF(`$col`, 0)), 0) FROM " . static::TABLE); }
    public function maximo(string $col): float { $this->columna($col); return (float)$this->scalar("SELECT COALESCE(MAX(`$col`), 0) FROM " . static::TABLE); }
    public function distintos(string $col): int { $this->columna($col); return (int)$this->scalar("SELECT COUNT(DISTINCT `$col`) FROM " . static::TABLE); }
    public function sumaProducto(string $a, string $b): float { $this->columna($a); $this->columna($b); return (float)$this->scalar("SELECT COALESCE(SUM(`$a` * `$b`), 0) FROM " . static::TABLE); }
    private function columna(string $col): void { if (!array_key_exists($col, $this->campos())) throw new \InvalidArgumentException("Columna no válida: $col"); }

    public function crear(array $d): int
    {
        $d = $this->soloColumnas($d);
        $cols = array_keys($d);
        $st = $this->db->prepare('INSERT INTO ' . static::TABLE . ' (`' . implode('`, `', $cols) . '`) VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')');
        $st->execute(array_values($d));
        $id = (int)$this->db->lastInsertId();
        $this->auditar('CREAR', $id, $d['codigo']);
        return $id;
    }

    public function actualizar(int $id, array $d): void
    {
        $d = $this->soloColumnas($d);
        $set = implode(', ', array_map(fn($c) => "`$c` = ?", array_keys($d)));
        $this->db->prepare('UPDATE ' . static::TABLE . " SET $set WHERE id = ?")->execute([...array_values($d), $id]);
        $this->auditar('EDITAR', $id, $d['codigo']);
    }

    public function eliminar(int $id): void
    {
        $r = $this->find($id);
        if (!$r) return;
        $this->db->prepare('DELETE FROM ' . static::TABLE . ' WHERE id = ?')->execute([$id]);
        $this->auditar('ELIMINAR', $id, $r['codigo']);
    }

    private function soloColumnas(array $d): array
    {
        $permitidas = array_merge(['codigo', 'descripcion', 'estado_id', 'responsable'], array_keys($this->campos()));
        return array_intersect_key($d, array_flip($permitidas));
    }

    public function guardarConfig(string $parametro, string $valor, int $version): void
    {
        $this->db->prepare('INSERT INTO configuraciones (modulo_id, parametro, valor, version) VALUES (?, ?, ?, ?)')->execute([static::MODULO, $parametro, $valor, $version]);
        $this->auditar('CONFIGURAR', null, $parametro);
    }

    public function configExiste(string $parametro, int $version): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM configuraciones WHERE modulo_id = ? AND parametro = ? AND version = ?');
        $st->execute([static::MODULO, $parametro, $version]);
        return (bool)$st->fetchColumn();
    }

    public function eliminarConfig(int $id): void
    {
        $this->db->prepare('DELETE FROM configuraciones WHERE id = ? AND modulo_id = ?')->execute([$id, static::MODULO]);
    }

    protected function auditar(string $accion, ?int $registroId, string $detalle): void
    {
        $this->db->prepare('INSERT INTO auditoria (modulo_id, accion, registro_id, detalle, usuario, ip) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([static::MODULO, $accion, $registroId, $detalle, self::$autor, $_SERVER['REMOTE_ADDR'] ?? null]);
    }
}
