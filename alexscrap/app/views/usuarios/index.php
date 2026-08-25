<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php if(isset($ok)): ?><div class="alert alert-success" data-dismiss="4000">✅ Usuario <?= $ok==='creado'?'creado':'actualizado' ?> correctamente.</div><?php endif; ?>
<?php if(isset($del)): ?><div class="alert alert-success" data-dismiss="4000">🗑️ Usuario desactivado.</div><?php endif; ?>
<?php if(isset($_GET['err'])&&$_GET['err']==='self'): ?><div class="alert alert-error">No puedes eliminar tu propia cuenta.</div><?php endif; ?>
<div class="page-header"><h2>Usuarios del Sistema</h2><a href="<?= BASE_URL ?>/usuario/crear" class="btn btn-primary">➕ Nuevo Usuario</a></div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>#</th><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Estado</th><th>Creado</th><th>Acciones</th></tr></thead>
<tbody>
<?php if(!empty($usuarios)): foreach($usuarios as $u): ?>
<tr>
  <td><?= $u['idusuario'] ?></td>
  <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
  <td><code><?= htmlspecialchars($u['usuario']) ?></code></td>
  <td><span class="badge <?= $u['rol']==='ADMIN'?'badge-gold':($u['rol']==='VENDEDOR'?'badge-green':'badge-blue') ?>"><?= $u['rol'] ?></span></td>
  <td><span class="badge <?= $u['activo']?'badge-green':'badge-gray' ?>"><?= $u['activo']?'Activo':'Inactivo' ?></span></td>
  <td><?= date('d/m/Y', strtotime($u['creado_en'])) ?></td>
  <td class="td-actions">
    <a href="<?= BASE_URL ?>/usuario/editar/<?= $u['idusuario'] ?>" class="btn btn-sm btn-gold">✏️</a>
    <?php if($u['idusuario'] != $_SESSION['idusuario']): ?>
    <a href="<?= BASE_URL ?>/usuario/eliminar/<?= $u['idusuario'] ?>" class="btn btn-sm btn-red" data-confirm="¿Desactivar usuario <?= htmlspecialchars($u['usuario']) ?>?">🗑️</a>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; else: ?><tr><td colspan="7" class="text-center text-muted" style="padding:32px">No hay usuarios</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
