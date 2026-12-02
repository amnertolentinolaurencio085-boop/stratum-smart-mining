<?php
$nombres = ['ver' => 'Ver e imprimir', 'registrar' => 'Registrar y editar', 'eliminar' => 'Eliminar', 'configurar' => 'Configurar', 'administrar' => 'Usuarios y auditoría'];
?>
<div class="heading">
  <div><p class="eyebrow">Administración</p><h1>Usuarios</h1><p class="subtitle">Cuentas con acceso al sistema y su rol. Solo los administradores pueden ver esta página.</p></div>
  <div class="actions"><a class="button primary" href="<?= url('usuarios/nuevo') ?>"><?= icon('plus') ?>Nuevo usuario</a></div>
</div>
<section class="panel"><div class="table-scroll"><table>
  <thead><tr><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Módulos asignados</th><th>Estado</th><th>Último acceso</th><th>Acciones</th></tr></thead>
  <tbody><?php foreach ($usuarios as $u): ?>
    <tr>
      <td><strong><?= e($u['nombre']) ?></strong><?= (int)$u['id'] === $yo ? ' <span class="subtitle">(tú)</span>' : '' ?></td>
      <td>@<?= e($u['usuario']) ?></td>
      <td><span class="role-tag role-<?= e($u['rol']) ?>"><?= e($roles[$u['rol']] ?? $u['rol']) ?></span></td>
      <td><?php $n = $conteo[(int)$u['id']] ?? 0; ?><?= $u['rol'] === 'admin' ? '<span class="subtitle">Todos (administrador)</span>' : ($n === $totalModulos ? 'Todos (' . $totalModulos . ')' : ($n === 0 ? '<span class="field-error" style="margin:0">Ninguno</span>' : e("$n de $totalModulos"))) ?></td>
      <td><?= (int)$u['activo'] ? badge(1, 'Activo') : badge(5, 'Inactivo') ?></td>
      <td><?= $u['ultimo_acceso'] ? e(fecha($u['ultimo_acceso'])) . ' ' . e(substr($u['ultimo_acceso'], 11, 5)) : '—' ?></td>
      <td><div class="table-actions"><a href="<?= url('usuarios/editar/' . (int)$u['id']) ?>" title="Editar" aria-label="Editar <?= e($u['usuario']) ?>"><?= icon('edit') ?></a></div></td>
    </tr>
  <?php endforeach; ?></tbody>
</table></div></section>
<section class="panel" style="margin-top:18px">
  <div class="panel-head"><div><h2>Permisos por rol</h2><p>Qué puede hacer cada rol dentro de los módulos que tiene asignados</p></div></div>
  <div class="table-scroll"><table>
    <thead><tr><th>Permiso</th><?php foreach ($roles as $r): ?><th><?= e($r) ?></th><?php endforeach; ?></tr></thead>
    <tbody><?php foreach ($nombres as $p => $txt): ?>
      <tr><td><?= e($txt) ?></td><?php foreach (array_keys($roles) as $r): ?><td><?= in_array($p, $permisos[$r], true) ? '<span class="perm si">' . icon('check') . 'Sí</span>' : '<span class="perm no">—</span>' ?></td><?php endforeach; ?></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</section>
