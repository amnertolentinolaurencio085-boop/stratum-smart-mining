<section class="panel settings-card">
  <p class="eyebrow">Motor de base de datos</p>
  <h1>No se pudo conectar a MySQL</h1>
  <p>Comprueba que MySQL esté iniciado en el panel de XAMPP y que la base <b>stratum_mining</b> exista. Para crearla con los datos de prueba, importa <code>database/stratum.sql</code> en phpMyAdmin o ejecuta:</p>
  <pre style="white-space:pre-wrap;background:var(--surface-2);padding:12px;border-radius:8px">C:\xampp\mysql\bin\mysql.exe -u root &lt; C:\xampp\htdocs\stratum-mining\database\stratum.sql</pre>
  <?php if (config('app.debug')): ?><p class="form-error"><?= e($error) ?></p><?php endif; ?>
</section>
