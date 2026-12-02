<div class="heading">
  <div><p class="eyebrow"><?= e(config('app.unidad')) ?> / Operaciones</p><h1>Gemelo digital 3D</h1><p class="subtitle">Explora el terreno, simula rutas y visualiza una malla de perforación.</p></div>
  <div class="actions"><button class="button primary" type="button" data-action="vr"><?= icon('glasses') ?>Realidad virtual</button></div>
</div>
<div class="tabs"><?php foreach ($pestanas as $n => $nombre): ?><a class="<?= $vista === $n ? 'active' : '' ?>" href="<?= url('gemelo?vista=' . $n) ?>"><?= e($nombre) ?></a><?php endforeach; ?></div>
<div class="viz-layout">
  <?php $large = true; $mode = $vista; require VIEWS . '/partials/mine.php'; ?>
  <aside class="viz-side">
  <section class="panel fleet-panel" id="fleet-panel" data-base="<?= e(url('modulos/2')) ?>" data-editar="<?= puede('registrar') ? 1 : 0 ?>" aria-live="polite">
    <div class="fleet-head"><div><h2>Equipo seleccionado</h2><p class="subtitle"><?= count($flota3d) ?> equipos de Gestión de flota</p></div><?= icon('truck') ?></div>
    <div class="fleet-detail" id="fleet-detail">
      <p class="fleet-hint"><?= icon('target') ?>Toca un camión en el modelo 3D o elige uno de la lista para ver su información.</p>
    </div>
    <div class="fleet-list" role="list">
      <?php foreach ($flota3d as $f): ?>
        <button type="button" class="fleet-chip s<?= (int)$f['estado_id'] ?>" data-fleet-id="<?= (int)$f['id'] ?>" role="listitem" title="<?= e($f['descripcion'] . ' · ' . $f['estado']) ?>"><i></i><?= e($f['codigo']) ?></button>
      <?php endforeach; ?>
      <?php if (!$flota3d): ?><p class="subtitle">No hay equipos registrados.</p><?php endif; ?>
    </div>
    <?php if (puede('registrar')): ?><a class="button primary fleet-add" href="<?= url('modulos/2/nuevo') ?>"><?= icon('plus') ?>Registrar camión</a><?php endif; ?>
  </section>
  <section class="panel controls">
    <div><h2>Control de escena</h2><p class="subtitle" style="margin-top:9px">Modelo ilustrativo interactivo</p></div>
    <hr>
    <label>Velocidad de simulación <span id="speed-value" class="control-value">1×</span><input type="range" id="speed" min="0" max="3" step="0.25" value="1" aria-label="Velocidad de simulación"></label>
    <label><input type="checkbox" id="route-layer" checked> Mostrar rutas de acarreo</label>
    <button class="button" type="button" data-action="reset3d"><?= icon('rotate') ?>Restablecer vista</button>
    <?php if (puede('registrar')): ?><a class="button" href="<?= url('modulos/' . $vista . '/nuevo') ?>"><?= icon('plus') ?>Registrar en este módulo</a><?php endif; ?>
    <div class="info-box">Los camiones y la excavadora salen de los registros de Gestión de flota. Sus posiciones y movimientos son simulados: la escena no está conectada a maquinaria ni a sensores reales.</div>
    <?php if ($vista === 3): ?><div class="info-box">Malla ilustrativa de 7 × 5 puntos. No calcula cargas explosivas ni constituye un plan de voladura operativo.</div><?php endif; ?>
  </section>
  </aside>
</div>
