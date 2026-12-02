<?php
declare(strict_types=1);

function e(mixed $v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_path(): string {
    static $base = null;
    if ($base === null) {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        if (str_ends_with($dir, '/public') && !str_contains($uri, '/public')) $dir = substr($dir, 0, -7);
        $base = rtrim($dir, '/');
    }
    return $base;
}
function url(string $path = ''): string { return base_path() . '/' . ltrim($path, '/'); }
function asset(string $path): string {
    $file = ROOT . '/public/assets/' . $path;
    return url('assets/' . $path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function config(string $key): mixed {
    $v = $GLOBALS['config'];
    foreach (explode('.', $key) as $k) $v = $v[$k] ?? null;
    return $v;
}

function num(mixed $n, int $dec = 2): string {
    if ($n === null || $n === '') return '—';
    if (!is_numeric($n)) return (string)$n;
    $s = number_format((float)$n, $dec, '.', ',');
    return str_contains($s, '.') ? rtrim(rtrim($s, '0'), '.') : $s;
}
function fecha(?string $d): string {
    if (!$d) return '—';
    $t = strtotime($d);
    $m = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    return date('d', $t) . ' ' . $m[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}

function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_csrf'] ?? ''))) {
        http_response_code(403);
        exit('La sesión expiró. Vuelve atrás y recarga la página.');
    }
}

function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m;
}

function icon(string $name, string $extra = ''): string {
    static $paths = null;
    $paths ??= (require APP . '/core/icons.php') + ['check' => 'M5 12l5 5L20 7', 'alert' => 'M12 3 2 21h20L12 3zM12 10v5M12 18h.01'];
    $d = $paths[$name] ?? $paths['box'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"' . $extra . '><path d="' . $d . '"/></svg>';
}

function badge(int $estado, string $nombre): string {
    return '<span class="badge s' . $estado . '"><i class="dot"></i>' . e($nombre) . '</span>';
}

function modulos(): array { static $m = null; return $m ??= require ROOT . '/config/modulos.php'; }

/** Catálogo de módulos filtrado por la asignación del usuario actual. */
function modulos_permitidos(): array { return array_intersect_key(modulos(), array_flip(\App\Core\Auth::modulosPermitidos())); }
function puede_modulo(int $id): bool { return \App\Core\Auth::puedeModulo($id); }

function usuario(): ?array { return \App\Core\Auth::usuario(); }
function puede(string $permiso): bool { return \App\Core\Auth::puede($permiso); }
function rol_nombre(string $rol): string { return \App\Core\Auth::rol($rol); }
function iniciales(string $nombre): string {
    $p = preg_split('/\s+/', trim($nombre)) ?: [''];
    return mb_strtoupper(mb_substr($p[0], 0, 1) . mb_substr($p[1] ?? '', 0, 1));
}
