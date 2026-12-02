<div class="heading">
  <div><p class="eyebrow"><?= e(config('app.unidad')) ?> / Operaciones</p><h1>Explora tus módulos</h1><?php $nAsig = count(\App\Core\Auth::modulosPermitidos()); $total = count(modulos()); ?>
  <p class="subtitle"><?= $nAsig === $total ? "$total módulos" : "$nAsig de $total módulos asignados a tu cuenta" ?>, cada uno con su modelo, vista y controlador, y su propia tabla en MySQL.</p></div>
</div>
<form class="filters" method="get" action="<?= url('modulos') ?>" style="border:0;padding:0 0 20px;background:none">
  <input name="q" value="<?= e($q) ?>" placeholder="Buscar en tus <?= $nAsig ?> módulos…" aria-label="Filtrar módulos">
  <button class="button" type="submit"><?= icon('search') ?>Buscar</button>
  <?php if ($q !== ''): ?><a class="link-button" href="<?= url('modulos') ?>">Ver todos</a><?php endif; ?>
</form>
<div class="module-grid">
<?php foreach ($items as $id => $m): ?>
  <a class="module-card" href="<?= url("modulos/$id") ?>">
    <span class="square"><?= icon($m['icono']) ?></span>
    <h3><?= e($m['nombre']) ?></h3>
    <p><?= e($m['descripcion']) ?></p>
    <footer><span>MÓDULO <?= str_pad((string)$id, 2, '0', STR_PAD_LEFT) ?> · <?= e($m['tabla']) ?></span><span><?= (int)$m['total'] ?> registros ↗</span></footer>
  </a>
<?php endforeach; ?>
</div>
<?php if (!$items): ?><div class="empty">Ningún módulo coincide con «<?= e($q) ?>».</div><?php endif; ?>
