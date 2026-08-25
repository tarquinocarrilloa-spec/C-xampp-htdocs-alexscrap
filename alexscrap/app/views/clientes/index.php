<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php if (isset($ok)): ?><div class="alert alert-success" data-dismiss="4000">✅ Cliente <?= $ok === 'creado' ? 'registrado' : 'actualizado' ?> correctamente.</div><?php endif; ?>
<?php if (isset($del)): ?><div class="alert alert-success" data-dismiss="4000">🗑️ Cliente eliminado.</div><?php endif; ?>
<div class="page-header">
  <h2>Clientes</h2>
  <a href="<?= BASE_URL ?>/cliente/crear" class="btn btn-primary">➕ Nuevo Cliente</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Compras</th><th>Total</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php if (!empty($clientes)): foreach ($clientes as $c): ?>
        <tr>
          <td><?= $c['idcliente'] ?></td>
          <td><strong><?= htmlspecialchars($c['nombre'].' '.$c['apellido']) ?></strong><br><span class="text-muted small"><?= htmlspecialchars($c['direccion']??'') ?></span></td>
          <td><?= htmlspecialchars($c['telefono'] ?? '—') ?></td>
          <td><?= htmlspecialchars($c['email'] ?? '—') ?></td>
          <td><?= $c['total_compras'] ?></td>
          <td><strong>Bs <?= number_format($c['total_gastado'],2) ?></strong></td>
          <td class="td-actions">
            <a href="<?= BASE_URL ?>/cliente/editar/<?= $c['idcliente'] ?>" class="btn btn-sm btn-gold">✏️</a>
            <?php if ($_SESSION['rol']==='ADMIN'): ?>
            <a href="<?= BASE_URL ?>/cliente/eliminar/<?= $c['idcliente'] ?>" class="btn btn-sm btn-red"
               data-confirm="¿Eliminar cliente <?= htmlspecialchars($c['nombre'].' '.$c['apellido']) ?>?">🗑️</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center text-muted" style="padding:32px">No hay clientes registrados</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
