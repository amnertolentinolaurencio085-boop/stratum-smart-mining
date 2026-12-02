<?php
$editar = isset($rid);
$val = function (string $c) use ($r, $campos): string {
    $v = $r[$c] ?? '';
    if ($v === null || $v === '') return '';
    $t = $campos[$c]['tipo'] ?? 'text';
    if ($t === 'number' && is_numeric($v)) { $v = (string)$v; if (str_contains($v, '.')) $v = rtrim(rtrim($v, '0'), '.'); }
    if ($t === 'time') $v = substr((string)$v, 0, 5);
    if ($t === 'datetime') $v = str_replace(' ', 'T', substr((string)$v, 0, 16));
    return e($v);
};
$err = fn(string $c): string => isset($errores[$c]) ? '<span class="field-error">' . e($errores[$c]) . '</span>' : '';
?>
<div class="heading">
  <div>
    <p class="eyebrow">Módulo <?= str_pad((string)$id, 2, '0', STR_PAD_LEFT) ?> · <?= e($meta['nombre']) ?></p>
    <h1><?= $editar ? 'Editar ' . e($r['codigo'] ?? 'registro') : 'Nuevo registro' ?></h1>
    <p class="subtitle"><?= e($meta['descripcion']) ?>. Los campos con <em class="req">*</em> son obligatorios.</p>
  </div>
  <div class="actions"><a class="button" href="<?= url("modulos/$id") ?>">← Volver al módulo</a></div>
</div>

<?php if ($errores): ?><div class="form-alert" role="alert"><?= icon('alert') ?>Revisa los campos marcados: <?= count($errores) ?> por corregir.</div><?php endif; ?>

<form class="panel record-form" method="post" action="<?= $accion ?>" novalidate>
  <?= csrf_field() ?>
  <div class="form-section"><h2>Identificación</h2>
    <div class="form-grid">
      <label>Código <em class="req">*</em><input name="codigo" required maxlength="40" value="<?= e($r['codigo'] ?? '') ?>" class="<?= isset($errores['codigo']) ? 'invalid' : '' ?>"><?= $err('codigo') ?></label>
      <label>Estado<select name="estado_id"><?php foreach ($estados as $sid => $n): ?><option value="<?= $sid ?>" <?= (int)($r['estado_id'] ?? 1) === $sid ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select><?= $err('estado_id') ?></label>
      <label class="full">Descripción <em class="req">*</em><textarea name="descripcion" required maxlength="500" rows="2" class="<?= isset($errores['descripcion']) ? 'invalid' : '' ?>"><?= e($r['descripcion'] ?? '') ?></textarea><?= $err('descripcion') ?></label>
      <label class="full">Responsable<input name="responsable" maxlength="120" value="<?= e($r['responsable'] ?? '') ?>" placeholder="Nombre · cargo"></label>
    </div>
  </div>
  <div class="form-section"><h2>Datos de <?= e(mb_strtolower($meta['nombre'])) ?></h2>
    <div class="form-grid">
    <?php foreach ($campos as $c => $f):
        $req = !empty($f['req']); $u = $f['unidad'] ?? '';
        $label = e($f['label']) . ($req ? ' <em class="req">*</em>' : '') . ($u && !str_contains($f['label'], $u) ? ' <small>(' . e($u) . ')</small>' : '');
        $cls = isset($errores[$c]) ? 'invalid' : '';
        $attrs = 'name="' . e($c) . '"' . ($req ? ' required' : '') . ($cls ? ' class="invalid"' : '');
        switch ($f['tipo']):
          case 'select':
            $opts = $f['opciones']; $cur = html_entity_decode($val($c), ENT_QUOTES);
            if ($cur !== '' && !in_array($cur, $opts, true)) array_unshift($opts, $cur); ?>
          <label><?= $label ?><select <?= $attrs ?>><option value="">Seleccionar…</option><?php foreach ($opts as $o): ?><option <?= $o === $cur ? 'selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select><?= $err($c) ?></label>
          <?php break;
          case 'textarea': ?>
          <label class="full"><?= $label ?><textarea <?= $attrs ?> rows="3" maxlength="2000"><?= $val($c) ?></textarea><?= $err($c) ?></label>
          <?php break;
          default:
            $type = ['number' => 'number', 'date' => 'date', 'time' => 'time', 'datetime' => 'datetime-local', 'month' => 'month'][$f['tipo']] ?? 'text';
            $extra = $type === 'number' ? ' step="' . e($f['step'] ?? 'any') . '"' . (isset($f['min']) ? ' min="' . $f['min'] . '"' : '') . (isset($f['max']) ? ' max="' . $f['max'] . '"' : '') . ' inputmode="decimal"' : ' maxlength="150"'; ?>
          <label><?= $label ?><input type="<?= $type ?>" <?= $attrs ?> value="<?= $val($c) ?>"<?= $extra ?>><?= $err($c) ?></label>
      <?php endswitch; endforeach; ?>
    </div>
  </div>
  <div class="modal-foot">
    <a class="button" href="<?= url("modulos/$id") ?>">Cancelar</a>
    <button class="button primary" type="submit"><?= icon('check') ?>Guardar en <?= e($meta['nombre']) ?></button>
  </div>
</form>
