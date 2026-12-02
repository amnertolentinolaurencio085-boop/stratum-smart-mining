<?php
$err = fn(string $c): string => isset($errores[$c]) ? '<span class="field-error">' . e($errores[$c]) . '</span>' : '';
$nombres = ['ver' => 'Ver módulos, reportes e imprimir', 'registrar' => 'Registrar y editar registros', 'eliminar' => 'Eliminar registros', 'configurar' => 'Configurar parámetros de módulos', 'administrar' => 'Administrar usuarios y auditoría'];
?>
<div class="heading">
  <div><p class="eyebrow">Cuenta</p><h1>Mi cuenta</h1><p class="subtitle">Datos de tu usuario y cambio de contraseña.</p></div>
</div>
<div class="account-grid">
  <section class="panel account-card">
    <div class="account-id"><div class="avatar"><?= e(iniciales($cuenta['nombre'])) ?></div><div><h2><?= e($cuenta['nombre']) ?></h2><p class="subtitle">@<?= e($cuenta['usuario']) ?> · <?= e(rol_nombre($cuenta['rol'])) ?></p></div></div>
    <dl class="account-data">
      <dt>Último acceso</dt><dd><?= $cuenta['ultimo_acceso'] ? e(fecha($cuenta['ultimo_acceso'])) . ' ' . e(substr($cuenta['ultimo_acceso'], 11, 5)) : '—' ?></dd>
      <dt>Cuenta creada</dt><dd><?= e(fecha($cuenta['created_at'])) ?></dd>
    </dl>
    <h3>Permisos de tu rol</h3>
    <ul class="perm-list">
      <?php foreach ($nombres as $p => $txt): ?><li class="<?= in_array($p, $permisos, true) ? 'si' : 'no' ?>"><?= icon(in_array($p, $permisos, true) ? 'check' : 'close') ?><?= e($txt) ?></li><?php endforeach; ?>
    </ul>
  </section>
  <form class="panel record-form" method="post" action="<?= url('cuenta/password') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="form-section"><h2>Cambiar contraseña</h2>
      <?php if ($errores): ?><div class="form-alert" role="alert"><?= icon('alert') ?>Revisa los campos marcados.</div><?php endif; ?>
      <div class="form-grid">
        <label class="full">Contraseña actual <em class="req">*</em><input type="password" name="actual" autocomplete="current-password" required maxlength="72" class="<?= isset($errores['actual']) ? 'invalid' : '' ?>"><?= $err('actual') ?></label>
        <label>Nueva contraseña <em class="req">*</em><input type="password" name="nueva" autocomplete="new-password" required minlength="8" maxlength="72" class="<?= isset($errores['nueva']) ? 'invalid' : '' ?>"><?= $err('nueva') ?></label>
        <label>Confirmar nueva contraseña <em class="req">*</em><input type="password" name="confirmacion" autocomplete="new-password" required maxlength="72"></label>
      </div>
      <p class="subtitle" style="margin-top:12px">Mínimo 8 caracteres, combinando letras y números.</p>
    </div>
    <div class="modal-foot"><button class="button primary" type="submit"><?= icon('check') ?>Actualizar contraseña</button></div>
  </form>
</div>
