<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php if(isset($ok)): ?><div class="alert alert-success" data-dismiss="4000">✅ Proveedor <?= $ok==='creado'?'registrado':'actualizado' ?>.</div><?php endif; ?>
<?php if(isset($del)): ?><div class="alert alert-success" data-dismiss="4000">🗑️ Proveedor eliminado.</div><?php endif; ?>
<?php if(isset($err)&&$err==='tiene_productos'): ?><div class="alert alert-error">⚠️ No se puede eliminar: tiene productos asociados.</div><?php endif; ?>
<div class="page-header"><h2>Proveedores</h2><?php if($_SESSION['rol']==='ADMIN'): ?><a href="<?= BASE_URL ?>/proveedor/crear" class="btn btn-primary">➕ Nuevo Proveedor</a><?php endif; ?></div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>#</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Dirección</th><?php if($_SESSION['rol']==='ADMIN'): ?><th>Acciones</th><?php endif; ?></tr></thead>
<tbody>
<?php if(!empty($proveedores)): foreach($proveedores as $p): ?>
<tr>
  <td><?= $p['idproveedor'] ?></td>
  <td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
  <td><?= htmlspecialchars($p['telefono']??'—') ?></td>
  <td><?= htmlspecialchars($p['email']??'—') ?></td>
  <td><?= htmlspecialchars($p['direccion']??'—') ?></td>
  <?php if($_SESSION['rol']==='ADMIN'): ?>
  <td class="td-actions">
    <a href="<?= BASE_URL ?>/proveedor/editar/<?= $p['idproveedor'] ?>" class="btn btn-sm btn-gold">✏️</a>
    <a href="<?= BASE_URL ?>/proveedor/eliminar/<?= $p['idproveedor'] ?>" class="btn btn-sm btn-red" data-confirm="¿Eliminar proveedor?">🗑️</a>
  </td>
  <?php endif; ?>
</tr>
<?php endforeach; else: ?><tr><td colspan="6" class="text-center text-muted" style="padding:32px">No hay proveedores</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
