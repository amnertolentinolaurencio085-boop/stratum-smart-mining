<?php
$err = fn(string $c): string => isset($errores[$c]) ? '<span class="field-error">' . e($errores[$c]) . '</span>' : '';
$inv = fn(string $c): string => isset($errores[$c]) ? 'invalid' : '';
?>
<div class="heading">
  <div><p class="eyebrow">Administración · Usuarios</p><h1><?= $id ? 'Editar @' . e($u['usuario'] ?? '') : 'Nuevo usuario' ?></h1><p class="subtitle">Los campos con <em class="req">*</em> son obligatorios.</p></div>
  <div class="actions"><a class="button" href="<?= url('usuarios') ?>">← Volver a usuarios</a></div>
</div>
<?php if ($errores): ?><div class="form-alert" role="alert"><?= icon('alert') ?>Revisa los campos marcados: <?= count($errores) ?> por corregir.</div><?php endif; ?>
<form class="panel record-form" method="post" action="<?= url($id ? "usuarios/actualizar/$id" : 'usuarios/guardar') ?>" novalidate>
  <?= csrf_field() ?>
  <div class="form-section"><h2>Datos de la cuenta</h2>
    <div class="form-grid">
      <label>Nombre completo <em class="req">*</em><input name="nombre" required maxlength="120" value="<?= e($u['nombre'] ?? '') ?>" class="<?= $inv('nombre') ?>"><?= $err('nombre') ?></label>
      <label>Usuario <em class="req">*</em><input name="usuario" required maxlength="60" autocapitalize="none" spellcheck="false" value="<?= e($u['usuario'] ?? '') ?>" class="<?= $inv('usuario') ?>"><?= $err('usuario') ?></label>
      <label>Rol <em class="req">*</em><select name="rol" class="<?= $inv('rol') ?>"><?php foreach ($roles as $k => $n): ?><option value="<?= e($k) ?>" <?= ($u['rol'] ?? '') === $k ? 'selected' : '' ?>><?= e($n) ?> — <?= e(implode(', ', $permisos[$k])) ?></option><?php endforeach; ?></select><?= $err('rol') ?></label>
      <label class="check-label"><input type="checkbox" name="activo" value="1" <?= !empty($u['activo']) ? 'checked' : '' ?>> Cuenta activa (puede iniciar sesión)<?= $err('activo') ?></label>
    </div>
  </div>
  <div class="form-section"><h2><?= $id ? 'Restablecer contraseña' : 'Contraseña' ?></h2>
    <?php if ($id): ?><p class="subtitle" style="margin:-4px 0 12px">Déjalo en blanco para mantener la contraseña actual.</p><?php endif; ?>
    <div class="form-grid">
      <label>Contraseña<?= $id ? '' : ' <em class="req">*</em>' ?><input type="password" name="password" autocomplete="new-password" maxlength="72" <?= $id ? '' : 'required' ?> class="<?= $inv('password') ?>"><?= $err('password') ?></label>
      <label>Confirmar contraseña<?= $id ? '' : ' <em class="req">*</em>' ?><input type="password" name="confirmacion" autocomplete="new-password" maxlength="72"></label>
    </div>
    <p class="subtitle" style="margin-top:12px">Mínimo 8 caracteres, combinando letras y números.</p>
  </div>
  <div class="modal-foot">
    <a class="button" href="<?= url('usuarios') ?>">Cancelar</a>
    <button class="button primary" type="submit"><?= icon('check') ?><?= $id ? 'Guardar cambios' : 'Crear usuario' ?></button>
  </div>
</form>
