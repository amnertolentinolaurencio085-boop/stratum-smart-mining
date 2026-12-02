<?php
$tituloListado ??= 'Reporte de registros';
$nn = str_pad((string)$id, 2, '0', STR_PAD_LEFT);
$cols = array_filter(array_keys($campos), fn($c) => array_filter($registros, fn($r) => $r[$c] !== null && $r[$c] !== ''));
$fmt = function (array $r, string $c) use ($campos): string {
    $v = $r[$c] ?? null; $f = $campos[$c];
    if ($v === null || $v === '') return '—';
    return match ($f['tipo']) { 'number' => num($v, 3), 'date' => fecha($v), 'time' => substr((string)$v, 0, 5), 'datetime' => fecha($v) . ' ' . substr((string)$v, 11, 5), default => (string)$v };
};
$alcance = implode(' · ', array_filter([$q !== '' ? "búsqueda «{$q}»" : '', $estado ? 'estado ' . ($estados[$estado] ?? '') : ''])) ?: 'todos los registros';
?>
<header class="ps-head">
  <div class="ps-brand"><b>STRATUM</b><span>Mining Intelligence · <?= e(config('app.unidad')) ?></span></div>
  <div class="ps-meta"><span>Módulo <?= $nn ?></span><span><?= e(fecha(date('Y-m-d'))) ?> <?= date('H:i') ?></span></div>
</header>
<h1><?= e($tituloListado) ?> · <?= e($meta['nombre']) ?></h1>
<p class="ps-sub"><?= count($registros) ?> registros · <?= e($alcance) ?></p>
<div class="ps-kpis"><?php foreach ($resumen as [$l, $v, $u]): ?><div><span><?= e($l) ?></span><b><?= e($v) ?> <?= e($u) ?></b></div><?php endforeach; ?></div>
<table class="ps-table">
  <thead><tr><th>Código</th><th>Descripción</th><th>Estado</th><?php foreach ($cols as $c): ?><th><?= e($campos[$c]['label']) ?><?= !empty($campos[$c]['unidad']) && !str_contains($campos[$c]['label'], $campos[$c]['unidad']) ? ' (' . e($campos[$c]['unidad']) . ')' : '' ?></th><?php endforeach; ?><th>Responsable</th><th>Fecha</th></tr></thead>
  <tbody>
  <?php foreach ($registros as $r): ?>
    <tr><td><b><?= e($r['codigo']) ?></b></td><td><?= e($r['descripcion']) ?></td><td><?= e($r['estado']) ?></td><?php foreach ($cols as $c): ?><td><?= e($fmt($r, $c)) ?></td><?php endforeach; ?><td><?= e($r['responsable'] ?? '—') ?></td><td><?= e(fecha($r['created_at'])) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php if (!$registros): ?><p>No hay registros para imprimir.</p><?php endif; ?>
<?php if ($configs): ?>
<h2>Parámetros de configuración</h2>
<table class="ps-table ps-narrow"><thead><tr><th>Parámetro</th><th>Valor</th><th>Versión</th></tr></thead><tbody>
<?php foreach ($configs as $c): ?><tr><td><?= e($c['parametro']) ?></td><td><?= e($c['valor']) ?></td><td>v<?= (int)$c['version'] ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php endif; ?>
<footer class="ps-foot"><span>Tabla <?= e($meta['tabla']) ?> · datos de prueba</span><span>Documento generado desde los registros del módulo. No constituye certificación de ingeniería.</span></footer>
