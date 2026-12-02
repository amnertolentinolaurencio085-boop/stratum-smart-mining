<div class="heading">
  <div><p class="eyebrow"><?= e(config('app.unidad')) ?> / Operaciones</p><h1>Centro de operaciones</h1><p class="subtitle">Una visión conectada de tu mina. Cada equipo, cada tonelada, cada decisión.</p></div>
  <div class="actions"><a class="button" href="<?= url('reportes') ?>"><?= icon('file') ?>Reportes</a><?php if (puede('registrar')): ?><a class="button primary" href="<?= url('modulos') ?>"><?= icon('plus') ?>Nuevo registro</a><?php endif; ?></div>
</div>

<div class="stats">
<?php foreach ($stats as [$label, $valor, $unidad, $ico, $pie]): ?>
  <div class="stat"><div class="stat-top"><?= e($label) ?><?= icon($ico) ?></div><div class="stat-value"><?= $valor ?><small><?= e($unidad) ?></small></div><div class="stat-foot"><span class="pill"><?= icon('activity', ' style="width:12px;height:12px"') ?></span><?= e($pie) ?></div></div>
<?php endforeach; ?>
</div>

<div class="dashboard-grid">
  <?php $large = false; $mode = 1; require VIEWS . '/partials/mine.php'; ?>
  <section class="panel">
    <div class="panel-head"><div><h2>Atención de la operación</h2><p>Registros que requieren revisión</p></div><span class="badge s4"><?= count($alertas) ?></span></div>
    <div class="alert-list">
      <?php foreach ($alertas as $i => $a): ?>
        <a class="alert-item" href="<?= url(puede('registrar') ? "modulos/{$a['id']}/editar/{$a['r']['id']}" : "modulos/{$a['id']}/ficha/{$a['r']['id']}") ?>">
          <div class="alert-icon <?= ['red', '', 'blue'][$i % 3] ?>"><?= icon($a['icono']) ?></div>
          <div class="alert-text"><b><?= e($a['r']['descripcion']) ?></b><?= e($a['detalle']) ?><small><?= e($a['r']['codigo']) ?> · <?= e(fecha($a['r']['created_at'])) ?></small></div>
        </a>
      <?php endforeach; ?>
      <?php if (!$alertas): ?><div class="empty">Sin alertas abiertas.</div><?php endif; ?>
    </div>
    <div class="alert-footer"><a class="link-button" href="<?= url('modulos') ?>">Revisar módulos <?= icon('arrow') ?></a></div>
  </section>
</div>

<div class="lower-grid">
  <section class="panel">
    <div class="panel-head"><div><h2>Estado de la flota</h2><p>Equipos de acarreo y carguío (módulo 02)</p></div><a class="link-button" href="<?= url('modulos/2') ?>">Ver toda la flota <?= icon('arrow') ?></a></div>
    <div class="table-scroll"><table>
      <thead><tr><th>Equipo</th><th>Estado</th><th>Ruta asignada</th><th>Velocidad</th></tr></thead>
      <tbody><?php foreach ($flota as $r): ?>
        <tr><td><div class="equipment-name"><span class="square"><?= icon('truck') ?></span><strong><?= e($r['codigo']) ?></strong></div></td><td><?= badge((int)$r['estado_id'], $r['estado']) ?></td><td><?= e($r['ruta'] ?? '—') ?></td><td><?= num($r['velocidad_km_h'], 1) ?> km/h</td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
  </section>
  <section class="panel">
    <div class="panel-head"><div><h2>Producción por banco</h2><p>Tonelaje registrado (módulo 01)</p></div><?= icon('chart') ?></div>
    <?php $max = max(1, ...array_map(fn($r) => (float)$r['toneladas'], $bancos ?: [['toneladas' => 1]])); ?>
    <div class="chart"><?php foreach ($bancos as $r): ?>
      <div class="bar-group"><div class="bar" style="height:<?= max(4, (float)$r['toneladas'] / $max * 85) ?>%" title="<?= e($r['codigo']) ?>: <?= num($r['toneladas'], 0) ?> t"></div><small><?= e($r['codigo']) ?></small></div>
    <?php endforeach; ?></div>
    <div class="chart-total"><span>Total acumulado</span><b><?= num($tonelaje, 0) ?> <small style="font-size:12px">t</small></b></div>
  </section>
</div>
