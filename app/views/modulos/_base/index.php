<?php
$columnas ??= array_slice(array_keys($campos), 0, 4);
$qs = http_build_query(array_filter(['q' => $q, 'estado' => $estado ?: null]));
$valor = function (array $r, string $c) use ($campos): string {
    $v = $r[$c] ?? null;
    if ($v === null || $v === '') return '—';
    $f = $campos[$c];
    if ($f['tipo'] === 'number') $v = num($v, 3);
    elseif ($f['tipo'] === 'date') $v = fecha($v);
    elseif ($f['tipo'] === 'time') $v = substr((string)$v, 0, 5);
    elseif ($f['tipo'] === 'datetime') $v = fecha($v) . ' ' . substr((string)$v, 11, 5);
    $u = $f['unidad'] ?? '';
    return e($v) . ($u && !str_contains($f['label'], $u) ? ' <small>' . e($u) . '</small>' : '');
};
?>
<div class="heading">
  <div>
    <p class="eyebrow">Módulo <?= str_pad((string)$id, 2, '0', STR_PAD_LEFT) ?> · <?= e(config('app.unidad')) ?></p>
    <h1><?= e($meta['nombre']) ?></h1>
    <p class="subtitle"><?= e($meta['descripcion']) ?></p>
  </div>
  <div class="actions">
    <?php if ($id <= 3): ?><a class="button" href="<?= url('gemelo?vista=' . $id) ?>"><?= icon('mountain') ?>Abrir visor 3D</a><?php endif; ?>
    <a class="button" href="<?= url("modulos/$id/listado" . ($qs ? "?$qs" : '')) ?>" target="_blank" rel="noopener"><?= icon('printer') ?>Imprimir listado</a>
    <?php if (puede('registrar')): ?><a class="button primary" href="<?= url("modulos/$id/nuevo") ?>"><?= icon('plus') ?>Nuevo registro</a><?php endif; ?>
  </div>
</div>

<div class="module-kpis">
  <?php foreach ($resumen as [$l, $v, $u]): ?>
    <div class="module-kpi"><span><?= e($l) ?></span><b><?= e($v) ?><?php if ($u): ?><small><?= e($u) ?></small><?php endif; ?></b></div>
  <?php endforeach; ?>
</div>

<div class="tabs">
  <a class="<?= $tab === 'registros' ? 'active' : '' ?>" href="<?= url("modulos/$id") ?>">Registros</a>
  <a class="<?= $tab === 'configuracion' ? 'active' : '' ?>" href="<?= url("modulos/$id?tab=configuracion") ?>">Configuración</a>
</div>

<?php if ($tab === 'registros'): ?>
<section class="panel">
  <form class="filters" method="get" action="<?= url("modulos/$id") ?>">
    <input name="q" value="<?= e($q) ?>" placeholder="Buscar código, descripción o dato…" aria-label="Buscar registros">
    <select name="estado" aria-label="Filtrar por estado">
      <option value="">Todos los estados</option>
      <?php foreach ($estados as $sid => $nombre): ?><option value="<?= $sid ?>" <?= $estado === $sid ? 'selected' : '' ?>><?= e($nombre) ?></option><?php endforeach; ?>
    </select>
    <button class="button" type="submit"><?= icon('search') ?>Filtrar</button>
    <?php if ($q !== '' || $estado): ?><a class="link-button" href="<?= url("modulos/$id") ?>">Limpiar</a><?php endif; ?>
    <span class="subtitle"><?= count($registros) ?> registros</span>
  </form>
  <div class="table-scroll">
    <table>
      <thead><tr><th>Código / descripción</th><th>Estado</th><?php foreach ($columnas as $c): ?><th><?= e($campos[$c]['label']) ?></th><?php endforeach; ?><th>Responsable</th><th>Fecha</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php foreach ($registros as $r): ?>
        <tr>
          <td><strong><?= e($r['codigo']) ?></strong><div class="subtitle"><?= e($r['descripcion']) ?></div></td>
          <td><?= badge((int)$r['estado_id'], $r['estado']) ?></td>
          <?php foreach ($columnas as $c): ?><td><?= $valor($r, $c) ?></td><?php endforeach; ?>
          <td><?= e($r['responsable'] ?? '—') ?></td>
          <td><?= e(fecha($r['created_at'])) ?></td>
          <td>
            <div class="table-actions">
              <?php if (puede('registrar')): ?><a href="<?= url("modulos/$id/editar/{$r['id']}") ?>" title="Editar" aria-label="Editar <?= e($r['codigo']) ?>"><?= icon('edit') ?></a><?php endif; ?>
              <a href="<?= url("modulos/$id/ficha/{$r['id']}") ?>" target="_blank" rel="noopener" title="Imprimir ficha" aria-label="Imprimir ficha de <?= e($r['codigo']) ?>"><?= icon('printer') ?></a>
              <?php if (puede('eliminar')): ?><form method="post" action="<?= url("modulos/$id/eliminar/{$r['id']}") ?>" data-confirm="¿Eliminar <?= e($r['codigo']) ?>? Esta acción no se puede deshacer.">
                <?= csrf_field() ?><button type="submit" title="Eliminar" aria-label="Eliminar <?= e($r['codigo']) ?>"><?= icon('trash') ?></button>
              </form><?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (!$registros): ?><div class="empty">No hay registros con estos filtros.<?php if (puede('registrar')): ?> <a href="<?= url("modulos/$id/nuevo") ?>">Añade un registro</a> para comenzar.<?php endif; ?></div><?php endif; ?>
  </div>
</section>
<?php else: ?>
<section class="panel">
  <div class="panel-head"><div><h2>Parámetros versionados</h2><p>Configuración propia del módulo</p></div></div>
  <?php if (puede('configurar')): ?>
  <form class="filters" method="post" action="<?= url("modulos/$id/config/guardar") ?>">
    <?= csrf_field() ?>
    <input name="parametro" placeholder="Parámetro" required maxlength="100" aria-label="Parámetro">
    <input name="valor" placeholder="Valor" required maxlength="1000" aria-label="Valor">
    <input name="version" type="number" min="1" value="1" style="width:90px;min-width:0" aria-label="Versión">
    <button class="button primary" type="submit"><?= icon('plus') ?>Añadir</button>
  </form>
  <?php else: ?><p class="subtitle" style="margin:0 0 12px">Solo un administrador puede modificar los parámetros.</p><?php endif; ?>
  <div class="table-scroll">
    <table>
      <thead><tr><th>Parámetro</th><th>Valor</th><th>Versión</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($configs as $c): ?>
        <tr><td><?= e($c['parametro']) ?></td><td><?= e($c['valor']) ?></td><td>v<?= (int)$c['version'] ?></td>
          <td><?php if (puede('configurar')): ?><form method="post" action="<?= url("modulos/$id/config/eliminar/{$c['id']}") ?>" data-confirm="¿Eliminar el parámetro «<?= e($c['parametro']) ?>»?" class="table-actions"><?= csrf_field() ?><button type="submit" aria-label="Eliminar parámetro"><?= icon('trash') ?></button></form><?php endif; ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (!$configs): ?><div class="empty">Sin parámetros. Puedes guardar versiones de cada valor.</div><?php endif; ?>
  </div>
</section>
<?php endif; ?>
