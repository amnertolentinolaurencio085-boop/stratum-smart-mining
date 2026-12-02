<?php
$activo ??= '';
$flash ??= flash();
$yo = usuario();
$nav = [
    ['', 'Panel general', 'grid', 'dashboard'],
    ['gemelo', 'Gemelo digital 3D', 'mountain', 'gemelo'],
    ['modulos/2', 'Gestión de flota', 'truck', 'flota'],
    ['modulos/4', 'Despacho de equipos', 'route', 'despacho'],
    ['modulos/6', 'Mantenimiento', 'wrench', 'mantenimiento'],
    ['modulos', 'Todos los módulos', 'layers', 'modulos'],
    ['reportes', 'Reportes y documentos', 'file', 'reportes'],
];
// Accesos directos solo a los módulos asignados al usuario
$atajos = ['gemelo' => [1, 2, 3], 'flota' => [2], 'despacho' => [4], 'mantenimiento' => [6]];
$asignados = $yo ? \App\Core\Auth::modulosPermitidos() : [];
$nav = array_values(array_filter($nav, fn($n) => !isset($atajos[$n[3]]) || array_intersect($atajos[$n[3]], $asignados)));
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#17191c">
<title><?= e($titulo ?? 'Stratum') ?> · Stratum</title>
<script>try{const t=localStorage.getItem('stratum.theme');if(t==='dark'||t==='light')document.documentElement.dataset.theme=t;}catch{}</script>
<link rel="icon" href="<?= asset('favicon.svg') ?>">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div class="brand"><?= icon('mountain') ?><div>stratum<small>MINING INTELLIGENCE</small></div></div>
    <div class="workspace"><span class="square"><?= icon('mountain') ?></span><div><b><?= e(config('app.unidad')) ?></b><small>Operación a cielo abierto</small></div></div>
    <div class="nav-label">Workspace</div>
    <nav>
    <?php foreach ($nav as [$href, $label, $ico, $key]): ?>
      <a class="nav <?= $activo === $key ? 'active' : '' ?>" href="<?= url($href) ?>"><?= icon($ico) ?><?= e($label) ?><?= $key === 'modulos' ? '<span class="count">' . count($asignados) . '</span>' : '' ?></a>
    <?php endforeach; ?>
    </nav>
    <?php if (puede('administrar')): ?>
    <div class="nav-label">Administración</div>
    <a class="nav <?= $activo === 'usuarios' ? 'active' : '' ?>" href="<?= url('usuarios') ?>"><?= icon('users') ?>Usuarios</a>
    <a class="nav <?= $activo === 'auditoria' ? 'active' : '' ?>" href="<?= url('auditoria') ?>"><?= icon('shield') ?>Auditoría de actividad</a>
    <?php endif; ?>
    <div class="sidebar-bottom">
    <?php if ($yo): ?>
      <a class="profile <?= $activo === 'cuenta' ? 'active' : '' ?>" href="<?= url('cuenta') ?>" title="Mi cuenta"><div class="avatar"><?= e(iniciales($yo['nombre'])) ?></div><div><?= e($yo['nombre']) ?><small><?= e(rol_nombre($yo['rol'])) ?> · @<?= e($yo['usuario']) ?></small></div></a>
      <form method="post" action="<?= url('logout') ?>" class="logout-form"><?= csrf_field() ?><button class="nav" type="submit"><?= icon('log') ?>Cerrar sesión</button></form>
    <?php endif; ?>
    </div>
  </aside>
  <main class="main">
    <header class="topbar">
      <div class="crumb"><button class="icon-button mobile-menu" type="button" data-action="menu" aria-label="Abrir menú"><?= icon('menu') ?></button>Workspace <?= icon('chevron') ?><strong><?= e($titulo ?? '') ?></strong></div>
      <div class="top-actions">
        <form class="global-search" action="<?= url('modulos') ?>" method="get" role="search"><?= icon('search') ?><input name="q" placeholder="Buscar módulos…" aria-label="Buscar módulos"><span class="key">↵</span></form>
        <span class="date"><?= icon('calendar') ?><?= e(fecha(date('Y-m-d'))) ?></span>
        <span class="demo-badge">PHP · MySQL</span>
        <button class="icon-button" type="button" data-action="theme" aria-label="Cambiar entre tema claro y oscuro" title="Tema claro / oscuro"><?= icon('theme') ?></button>
        <?php if ($yo): ?><a class="avatar" href="<?= url('cuenta') ?>" title="<?= e($yo['nombre']) ?> · <?= e(rol_nombre($yo['rol'])) ?>" aria-label="Mi cuenta"><?= e(iniciales($yo['nombre'])) ?></a><?php endif; ?>
      </div>
    </header>
    <div class="content">
      <?= $content ?>
      <div class="footline"><span>STRATUM <span style="margin:0 8px">/</span> Smart Digging &amp; Autonomous Fleet</span><span>Navegador → Apache → PHP (MVC) → MySQL · datos de prueba</span></div>
    </div>
  </main>
</div>
<div id="toast" role="status" class="<?= $flash ? 'show' : '' ?>"><?= e($flash) ?></div>
<script type="module" src="<?= asset('js/ui.js') ?>"></script>
</body>
</html>
