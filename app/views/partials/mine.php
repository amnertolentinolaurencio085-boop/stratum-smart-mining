<section class="panel">
  <div class="panel-head"><div><h2><?= $large ? 'Explorador de operación' : 'Vista de la operación' ?></h2><p>Modelo topográfico · Mina Andina</p></div>
    <?= $large ? '<span class="badge">Escena ilustrativa</span>' : '<a class="link-button" href="' . url('gemelo') . '">Explorar gemelo 3D ' . icon('arrow') . '</a>' ?></div>
  <div class="mine-wrap">
<?php $flota3d ??= null; $camiones = $flota3d === null ? 6 : count(array_filter($flota3d, fn($r) => !preg_match('/excavadora|cargador|pala/iu', $r['equipo'] . ' ' . $r['descripcion']))); ?>
    <div class="mine-host" data-large="<?= $large ? 1 : 0 ?>" data-mode="<?= (int)$mode ?>"></div>
    <?php if ($flota3d !== null): ?><script type="application/json" id="flota-3d"><?= json_encode($flota3d, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script><?php endif; ?>
    <div class="mine-top"><span class="live"><i class="dot"></i>SIMULACIÓN 3D</span><span class="coordinate">BANCO NORTE · COTA 240</span></div>
    <div class="mine-bottom">
      <div class="legend"><span><i></i>Ruta de acarreo</span><span><i></i>Equipos</span></div>
      <div class="model-tools">
        <button type="button" data-action="pause" aria-label="Pausar simulación"><?= icon('pause') ?></button>
        <button type="button" data-action="reset3d" aria-label="Restablecer cámara"><?= icon('rotate') ?></button>
        <?php if (!$large): ?><a href="<?= url('gemelo') ?>" aria-label="Ampliar visor"><?= icon('expand') ?></a><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="mine-footer"><span><?= icon('mountain') ?>7 niveles de banco · <?= $camiones ?> <?= $camiones === 1 ? 'camión' : 'camiones' ?> de la flota registrada y cargador frontal</span><span><?= $flota3d !== null ? 'Toca un equipo para ver su información · ' : '' ?>Arrastra para girar · Rueda para acercar</span></div>
</section>
