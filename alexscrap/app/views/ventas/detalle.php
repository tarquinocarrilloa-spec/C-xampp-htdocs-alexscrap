<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/venta">Tickets de Venta</a> / Detalle</div>
    <h2>Ticket de Venta #<?= $venta['idventa'] ?></h2>
  </div>
  <div class="flex gap-2 no-print">
    <button onclick="window.print()" class="btn btn-outline">🖨️ Imprimir</button>
    <a href="<?= BASE_URL ?>/venta" class="btn btn-outline">← Volver</a>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header"><h3>Información del Ticket</h3></div>
    <div class="card-body">
      <table>
        <tr><td class="text-muted" style="width:140px;padding:8px 0">Ticket N°:</td><td><strong>#<?= $venta['idventa'] ?></strong></td></tr>
        <tr><td class="text-muted" style="padding:8px 0">Fecha:</td><td><?= date('d/m/Y H:i', strtotime($venta['fecha'])) ?></td></tr>
        <tr><td class="text-muted" style="padding:8px 0">Cliente:</td><td><?= htmlspecialchars($venta['cliente_nombre']) ?></td></tr>
        <?php if ($venta['cliente_tel']): ?>
        <tr><td class="text-muted" style="padding:8px 0">Teléfono:</td><td><?= htmlspecialchars($venta['cliente_tel']) ?></td></tr>
        <?php endif; ?>
        <tr><td class="text-muted" style="padding:8px 0">Vendedor:</td><td><?= htmlspecialchars($venta['vendedor']) ?></td></tr>
        <?php if ($venta['observacion']): ?>
        <tr><td class="text-muted" style="padding:8px 0">Observación:</td><td><?= htmlspecialchars($venta['observacion']) ?></td></tr>
        <?php endif; ?>
        <tr>
          <td class="text-muted" style="padding:8px 0">Total:</td>
          <td><strong style="font-size:20px;color:var(--gold)">Bs <?= number_format($venta['total'], 2) ?></strong></td>
        </tr>
      </table>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-header"><h3>Productos Vendidos</h3></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Producto</th><th>Categoría</th><th>Cantidad</th><th>Tipo</th><th>Precio Unit.</th><th>Subtotal</th></tr>
      </thead>
      <tbody>
        <?php foreach ($detalle as $d): $esMayor = $d['cantidad'] >= VENTA_MAYOR_UMBRAL; ?>
        <tr>
          <td>
            <div class="prod-cell">
              <?php if (!empty($d['imagen'])): ?>
                <img class="prod-photo" src="<?= BASE_URL ?>/../assets/uploads/productos/<?= htmlspecialchars($d['imagen']) ?>" alt="">
              <?php else: ?>
                <div class="prod-photo-empty"><i class="bi bi-image"></i></div>
              <?php endif; ?>
              <div>
                <strong><?= htmlspecialchars($d['nombreproducto']) ?></strong>
                <?php if ($d['marca']): ?><br><span class="text-muted small"><?= htmlspecialchars($d['marca']) ?></span><?php endif; ?>
              </div>
            </div>
          </td>
          <td><?= htmlspecialchars($d['nombrecat'] ?? '—') ?></td>
          <td><?= $d['cantidad'] ?></td>
          <td>
            <?php if ($esMayor): ?>
              <span class="badge badge-purple">Por Mayor</span>
            <?php else: ?>
              <span class="badge badge-blue">Por Unidad</span>
            <?php endif; ?>
          </td>
          <td>Bs <?= number_format($d['preciounitario'], 2) ?></td>
          <td><strong>Bs <?= number_format($d['subtotal'], 2) ?></strong></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="5" class="text-right"><strong>TOTAL</strong></td>
          <td><strong style="color:var(--primary);font-size:16px">Bs <?= number_format($venta['total'], 2) ?></strong></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
