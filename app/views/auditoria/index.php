<div class="heading">
  <div><p class="eyebrow">Administración</p><h1>Auditoría de actividad</h1><p class="subtitle">Últimas 100 acciones registradas en el sistema en la tabla <b>auditoria</b>.</p></div>
</div>
<section class="panel"><div class="table-scroll"><table>
  <thead><tr><th>Fecha</th><th>Acción</th><th>Módulo</th><th>Detalle</th><th>Usuario</th><th>IP</th></tr></thead>
  <tbody><?php foreach ($rows as $r): ?>
    <tr><td><?= e(fecha($r['created_at'])) ?> <?= e(substr($r['created_at'], 11, 5)) ?></td><td><strong><?= e($r['accion']) ?></strong></td><td><?= e($r['modulo'] ?? 'Sistema') ?></td><td><?= e($r['detalle']) ?></td><td><?= $r['usuario'] ? '@' . e($r['usuario']) : '—' ?></td><td><?= e($r['ip'] ?? '—') ?></td></tr>
  <?php endforeach; ?></tbody>
</table><?php if (!$rows): ?><div class="empty">Los cambios aparecerán aquí.</div><?php endif; ?></div></section>
