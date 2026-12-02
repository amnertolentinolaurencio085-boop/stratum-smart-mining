<div class="heading">
  <div><p class="eyebrow">Error 403</p><h1>Acceso restringido</h1><p class="subtitle"><?= !empty($mensaje) ? e($mensaje) : 'Tu rol (' . e(rol_nombre(usuario()['rol'] ?? '')) . ') no tiene permiso para esta acción. Si la necesitas, pídesela al administrador.' ?></p></div>
  <div class="actions"><a class="button primary" href="<?= url('') ?>">Ir al panel general</a></div>
</div>
