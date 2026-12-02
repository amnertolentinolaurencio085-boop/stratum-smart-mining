<div class="heading">
  <div><p class="eyebrow"><?= e(config('app.unidad')) ?> / Documentos</p><h1>Reportes y documentos</h1><p class="subtitle">Cada reporte abre el listado imprimible del módulo de origen (A4 horizontal). Desde el navegador puedes imprimirlo o guardarlo como PDF.</p></div>
  <div class="actions"><a class="button" href="<?= url('auditoria') ?>"><?= icon('shield') ?>Ver auditoría</a></div>
</div>
<div class="report-grid">
<?php foreach ($reportes as $i => $rep): ?>
  <section class="panel report-card">
    <span class="square"><?= icon('file') ?></span>
    <div>
      <p class="eyebrow">Reporte <?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></p>
      <h3><?= e($rep['nombre']) ?></h3>
      <p>Fuente: <?= e($rep['fuente']) ?> · tabla <?= e($rep['tabla']) ?></p>
      <a class="button" href="<?= url("modulos/{$rep['modulo']}/listado") ?>" target="_blank" rel="noopener"><?= icon('printer') ?>Abrir e imprimir</a>
    </div>
  </section>
<?php endforeach; ?>
</div>
