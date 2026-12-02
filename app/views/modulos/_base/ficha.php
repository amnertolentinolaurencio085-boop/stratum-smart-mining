<?php
$tituloFicha ??= 'Ficha de registro';
$nn = str_pad((string)$id, 2, '0', STR_PAD_LEFT);
$fmt = function (string $c) use ($r, $campos): string {
    $v = $r[$c] ?? null; $f = $campos[$c];
    if ($v === null || $v === '') return '—';
    return match ($f['tipo']) { 'number' => num($v, 3), 'date' => fecha($v), 'time' => substr((string)$v, 0, 5), 'datetime' => fecha($v) . ' ' . substr((string)$v, 11, 5), default => (string)$v };
};
?>
<header class="ps-head">
  <div class="ps-brand"><b>STRATUM</b><span>Mining Intelligence · <?= e(config('app.unidad')) ?></span></div>
  <div class="ps-meta"><span>Módulo <?= $nn ?></span><span><?= e(fecha(date('Y-m-d'))) ?> <?= date('H:i') ?></span></div>
</header>
<h1><?= e($tituloFicha) ?></h1>
<p class="ps-sub"><?= e($meta['nombre']) ?></p>
<div class="ps-grid">
  <table class="ps-kv"><tbody>
    <tr><th>Código</th><td><b><?= e($r['codigo']) ?></b></td></tr>
    <tr><th>Descripción</th><td><?= e($r['descripcion']) ?></td></tr>
    <tr><th>Estado</th><td><?= e($r['estado']) ?></td></tr>
    <tr><th>Responsable</th><td><?= e($r['responsable'] ?? '—') ?></td></tr>
    <tr><th>Fecha de registro</th><td><?= e(fecha($r['created_at'])) ?> <?= e(substr($r['created_at'], 11, 5)) ?></td></tr>
    <tr><th>Última modificación</th><td><?= e(fecha($r['updated_at'])) ?> <?= e(substr($r['updated_at'], 11, 5)) ?></td></tr>
  </tbody></table>
  <div class="ps-qr"><div data-qr="STRATUM|M<?= $nn ?>|<?= e($r['codigo']) ?>|<?= (int)$r['id'] ?>"></div><small><?= e($r['codigo']) ?></small></div>
</div>
<h2>Datos del registro</h2>
<table class="ps-kv ps-data"><tbody>
<?php foreach ($campos as $c => $f): ?>
  <tr><th><?= e($f['label']) ?><?= !empty($f['unidad']) && !str_contains($f['label'], $f['unidad']) ? ' (' . e($f['unidad']) . ')' : '' ?></th><td><?= e($fmt($c)) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<div class="ps-sign"><div>Elaborado por</div><div>Revisado por</div><div>Aprobado por</div></div>
<footer class="ps-foot"><span>Tabla <?= e($meta['tabla']) ?> · registro #<?= (int)$r['id'] ?> · datos de prueba</span><span>Documento generado desde los registros del módulo. No constituye certificación de ingeniería.</span></footer>
