<main class="auth">
  <div class="auth-logo"><span><?= icon('mountain') ?></span>Stratum</div>

  <h2 class="auth-claim">Centro de operaciones mineras</h2>

  <form class="auth-card" method="post" action="<?= url('login') ?>" novalidate>
    <?= csrf_field() ?>
    <h1>Iniciar sesión</h1>

    <?php if ($aviso): ?><div class="auth-note" role="status"><?= icon('check') ?><?= e($aviso) ?></div><?php endif; ?>

    <div class="stack">
      <label>Usuario<input name="usuario" value="<?= e($usuario) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required maxlength="60" autofocus></label>
      <label>Contraseña
        <span class="password-field"><input type="password" name="password" autocomplete="current-password" required maxlength="72"><button type="button" class="auth-show" data-action="toggle-password" aria-label="Mostrar u ocultar contraseña">Mostrar</button></span>
      </label>
    </div>
    <?php if ($error): ?><p class="auth-error" role="alert"><?= e($error) ?></p><?php endif; ?>

    <button class="auth-submit" type="submit">Entrar<span aria-hidden="true">→</span></button>
  </form>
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
