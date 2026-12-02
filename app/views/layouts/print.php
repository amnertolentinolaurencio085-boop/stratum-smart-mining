<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($titulo ?? 'Impresión') ?> · Stratum</title>
<link rel="icon" href="<?= asset('favicon.svg') ?>">
<link rel="stylesheet" href="<?= asset('css/print.css') ?>">
<style>@page{size:A4 <?= $orientacion === 'landscape' ? 'landscape' : 'portrait' ?>;margin:12mm}</style>
</head>
<body class="print-body <?= $orientacion === 'landscape' ? 'is-landscape' : '' ?>">
<div class="print-toolbar">
  <a class="pt-btn" href="<?= url('modulos/' . $id) ?>">← Volver al módulo</a>
  <span><?= e($meta['nombre']) ?></span>
  <button class="pt-btn primary" type="button" onclick="window.print()">Imprimir</button>
</div>
<section class="print-sheet"><?= $content ?></section>
<script src="<?= asset('js/vendor/qrcode.js') ?>"></script>
<script>
document.querySelectorAll('[data-qr]').forEach(el=>{try{const q=qrcode(0,'M');q.addData(el.dataset.qr);q.make();el.innerHTML=q.createSvgTag({cellSize:4,margin:6,scalable:true});}catch(e){el.textContent='QR no disponible';}});
</script>
</body>
</html>
