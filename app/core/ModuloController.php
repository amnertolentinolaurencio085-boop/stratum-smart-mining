<?php
declare(strict_types=1);

namespace App\Core;

abstract class ModuloController extends Controller
{
    protected const PREFIJO = 'REG-';

    abstract protected function modelo(): Model;
    abstract protected function vistas(): string;

    protected function indicadores(): array
    {
        $m = $this->modelo();
        return [['Registros', $m->total(), ''], ['Operativos', $m->contarEstados([1]), ''], ['Requieren atención', $m->contarEstados([4]), '']];
    }

    protected function reglas(array &$d, array &$e): void {}

    protected function sugeridos(): array { return []; }

    protected function siguienteCodigo(): string
    {
        $max = 0;
        foreach ($this->modelo()->codigosConPrefijo(static::PREFIJO) as $c) {
            $n = substr($c, strlen(static::PREFIJO));
            if (ctype_digit($n)) $max = max($max, (int)$n);
        }
        return static::PREFIJO . str_pad((string)($max + 1), 3, '0', STR_PAD_LEFT);
    }

    protected function validar(array $in, ?int $id = null): array
    {
        $m = $this->modelo();
        $d = []; $e = [];
        $d['codigo'] = trim((string)($in['codigo'] ?? ''));
        $d['descripcion'] = trim((string)($in['descripcion'] ?? ''));
        $d['estado_id'] = (int)($in['estado_id'] ?? 1);
        $d['responsable'] = trim((string)($in['responsable'] ?? '')) ?: null;

        if ($d['codigo'] === '') $e['codigo'] = 'El código es obligatorio.';
        elseif (mb_strlen($d['codigo']) > 40) $e['codigo'] = 'Máximo 40 caracteres.';
        elseif ($m->codigoExiste($d['codigo'], $id)) $e['codigo'] = "Ya existe un registro con el código {$d['codigo']} en este módulo.";
        if ($d['descripcion'] === '') $e['descripcion'] = 'La descripción es obligatoria.';
        elseif (mb_strlen($d['descripcion']) > 500) $e['descripcion'] = 'Máximo 500 caracteres.';
        if (!array_key_exists($d['estado_id'], $m->estados())) $e['estado_id'] = 'Estado no válido.';
        if ($d['responsable'] !== null && mb_strlen($d['responsable']) > 120) $e['responsable'] = 'Máximo 120 caracteres.';

        foreach ($m->campos() as $col => $f) {
            $v = trim((string)($in[$col] ?? ''));
            if ($v === '') { if (!empty($f['req'])) $e[$col] = "Completa «{$f['label']}»."; $d[$col] = null; continue; }
            switch ($f['tipo']) {
                case 'number':
                    $v = str_replace(',', '.', $v);
                    if (!is_numeric($v)) { $e[$col] = "«{$f['label']}» debe ser un número."; break; }
                    if (isset($f['min']) && (float)$v < $f['min']) $e[$col] = "«{$f['label']}» no puede ser menor que {$f['min']}.";
                    if (isset($f['max']) && (float)$v > $f['max']) $e[$col] = "«{$f['label']}» no puede ser mayor que {$f['max']}.";
                    break;
                case 'date': if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) || !strtotime($v)) $e[$col] = 'Fecha no válida.'; break;
                case 'time': if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $v)) $e[$col] = 'Hora no válida.'; break;
                case 'datetime': $v = str_replace('T', ' ', $v); if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/', $v)) $e[$col] = 'Fecha y hora no válidas.'; break;
                case 'month': if (!preg_match('/^\d{4}-\d{2}$/', $v)) $e[$col] = 'Período no válido (AAAA-MM).'; break;
                default: if (mb_strlen($v) > ($f['tipo'] === 'textarea' ? 2000 : 150)) $e[$col] = 'Texto demasiado largo.';
            }
            $d[$col] = $v;
        }
        if (!$e) $this->reglas($d, $e);
        return [$d, $e];
    }

    protected function meta(): array { return modulos()[$this->modelo()::MODULO]; }
    private function base(): string { return 'modulos/' . $this->modelo()::MODULO; }

    private function datos(array $extra = []): array
    {
        $m = $this->modelo();
        return $extra + ['meta' => $this->meta(), 'id' => $m::MODULO, 'campos' => $m->campos(), 'estados' => $m->estados(), 'titulo' => $this->meta()['nombre'], 'activo' => $this->meta()['nav'] ?? 'modulos'];
    }

    public function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $estado = (int)($_GET['estado'] ?? 0);
        $tab = ($_GET['tab'] ?? '') === 'configuracion' ? 'configuracion' : 'registros';
        $m = $this->modelo();
        $this->render("modulos/{$this->vistas()}/index", $this->datos([
            'registros' => $m->all($q, $estado), 'q' => $q, 'estado' => $estado, 'tab' => $tab,
            'resumen' => $this->indicadores(), 'configs' => $m->configuraciones(), 'flash' => flash(),
        ]));
    }

    public function nuevo(): void
    {
        $r = ['codigo' => $this->siguienteCodigo(), 'estado_id' => 1, 'responsable' => 'Operador demo'] + $this->sugeridos();
        $this->render("modulos/{$this->vistas()}/form", $this->datos(['r' => $r, 'errores' => [], 'accion' => url($this->base() . '/guardar')]));
    }

    public function guardar(): void
    {
        csrf_check();
        [$d, $err] = $this->validar($_POST);
        if ($err) {
            http_response_code(422);
            $this->render("modulos/{$this->vistas()}/form", $this->datos(['r' => $_POST, 'errores' => $err, 'accion' => url($this->base() . '/guardar')]));
            return;
        }
        $this->modelo()->crear($d);
        flash("{$d['codigo']} registrado en {$this->meta()['nombre']}.");
        $this->redirect($this->base());
    }

    public function editar(int $rid): void
    {
        $r = $this->modelo()->find($rid) ?? $this->notFound('El registro no existe.');
        $this->render("modulos/{$this->vistas()}/form", $this->datos(['r' => $r, 'rid' => $rid, 'errores' => [], 'accion' => url($this->base() . "/actualizar/$rid")]));
    }

    public function actualizar(int $rid): void
    {
        csrf_check();
        $this->modelo()->find($rid) ?? $this->notFound('El registro no existe.');
        [$d, $err] = $this->validar($_POST, $rid);
        if ($err) {
            http_response_code(422);
            $this->render("modulos/{$this->vistas()}/form", $this->datos(['r' => $_POST, 'rid' => $rid, 'errores' => $err, 'accion' => url($this->base() . "/actualizar/$rid")]));
            return;
        }
        $this->modelo()->actualizar($rid, $d);
        flash("{$d['codigo']} actualizado.");
        $this->redirect($this->base());
    }

    public function eliminar(int $rid): void
    {
        csrf_check();
        $this->modelo()->eliminar($rid);
        flash('Registro eliminado.');
        $this->redirect($this->base());
    }

    public function ficha(int $rid): void
    {
        $r = $this->modelo()->find($rid) ?? $this->notFound('El registro no existe.');
        $this->render("modulos/{$this->vistas()}/ficha", $this->datos(['r' => $r, 'orientacion' => 'portrait']), 'layouts/print');
    }

    public function listado(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $estado = (int)($_GET['estado'] ?? 0);
        $m = $this->modelo();
        $this->render("modulos/{$this->vistas()}/listado", $this->datos([
            'registros' => $m->all($q, $estado), 'q' => $q, 'estado' => $estado, 'resumen' => $this->indicadores(), 'configs' => $m->configuraciones(), 'orientacion' => 'landscape',
        ]), 'layouts/print');
    }

    public function guardarConfig(): void
    {
        csrf_check();
        $p = mb_substr(trim((string)($_POST['parametro'] ?? '')), 0, 100);
        $v = mb_substr(trim((string)($_POST['valor'] ?? '')), 0, 1000);
        $ver = max(1, (int)($_POST['version'] ?? 1));
        if ($p === '' || $v === '') flash('Completa el parámetro y su valor.');
        elseif ($this->modelo()->configExiste($p, $ver)) flash("La versión v$ver de «{$p}» ya existe. Usa un número de versión nuevo.");
        else { $this->modelo()->guardarConfig($p, $v, $ver); flash('Parámetro guardado.'); }
        $this->redirect($this->base() . '?tab=configuracion');
    }

    public function eliminarConfig(int $cid): void
    {
        csrf_check();
        $this->modelo()->eliminarConfig($cid);
        flash('Parámetro eliminado.');
        $this->redirect($this->base() . '?tab=configuracion');
    }
}
