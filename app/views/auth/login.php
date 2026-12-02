<main class="auth">
  <section class="auth-hero" aria-hidden="true">
    <div class="brand"><?= icon('mountain') ?><div>stratum<small>MINING INTELLIGENCE</small></div></div>
    <div class="auth-hero-text">
      <p class="eyebrow"><?= e(config('app.unidad')) ?></p>
      <h2>Gestión minera integrada</h2>
      <p>20 módulos de operación, gemelo digital 3D, reportes imprimibles y trazabilidad en un solo sistema.</p>
      <ul class="auth-points">
        <li><?= icon('layers') ?>Topografía, flota, voladuras, planta y HSEQ</li>
        <li><?= icon('shield') ?>Acceso por roles y auditoría de actividad</li>
        <li><?= icon('printer') ?>Fichas y listados A4 con código QR</li>
      </ul>
    </div>
    <span class="auth-foot">Navegador → Apache → PHP (MVC) → MySQL</span>
  </section>

  <section class="auth-panel">
    <form class="auth-card" method="post" action="<?= url('login') ?>" novalidate>
      <?= csrf_field() ?>
      <div class="auth-brand-mobile"><?= icon('mountain') ?>stratum</div>
      <h1>Iniciar sesión</h1>
      <p class="subtitle">Ingresa con tu usuario asignado para acceder al sistema.</p>

      <?php if ($aviso): ?><div class="auth-note" role="status"><?= icon('check') ?><?= e($aviso) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="form-alert" role="alert"><?= icon('alert') ?><?= e($error) ?></div><?php endif; ?>

      <div class="stack">
        <label>Usuario<input name="usuario" value="<?= e($usuario) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required maxlength="60" autofocus></label>
        <label>Contraseña
          <span class="password-field"><input type="password" name="password" autocomplete="current-password" required maxlength="72"><button type="button" class="link-button" data-action="toggle-password" aria-label="Mostrar u ocultar contraseña">Mostrar</button></span>
        </label>
      </div>
      <button class="button primary auth-submit" type="submit"><?= icon('arrow') ?>Ingresar</button>
      <p class="auth-help">¿No tienes acceso? Solicita una cuenta al administrador del sistema.</p>
    </form>
  </section>
</main>
<script>
document.addEventListener('click', e => {
  const b = e.target.closest('[data-action="toggle-password"]');
  if (!b) return;
  const i = b.parentElement.querySelector('input');
  const ver = i.type === 'password';
  i.type = ver ? 'text' : 'password';
  b.textContent = ver ? 'Ocultar' : 'Mostrar';
});
</script>
