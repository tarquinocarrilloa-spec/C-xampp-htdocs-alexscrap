<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › Reportes</div>
    <h2>Reportes del Sistema</h2>
  </div>
</div>

<!-- Ventas por período -->
<div class="reporte-box mb-3">
  <h3>📊 Resumen de Ventas</h3>
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-header"><span class="stat-label">Ventas Hoy</span><span class="stat-icon">📈</span></div>
      <div class="stat-value orange">Bs <?= number_format($ventasHoy ?? 0, 2) ?></div>
      <div class="stat-sub"><?= $numVentasHoy ?? 0 ?> transacciones</div>
    </div>
    <div class="stat-card">
      <div class="stat-header"><span class="stat-label">Este Mes</span><span class="stat-icon">📅</span></div>
      <div class="stat-value orange">Bs <?= number_format($ventasMes ?? 0, 2) ?></div>
      <div class="stat-sub"><?= $numVentasMes ?? 0 ?> transacciones</div>
    </div>
    <div class="stat-card">
      <div class="stat-header"><span class="stat-label">Total Acumulado</span><span class="stat-icon">💰</span></div>
      <div class="stat-value green">Bs <?= number_format($ventasTotal ?? 0, 2) ?></div>
      <div class="stat-sub">histórico del sistema</div>
    </div>
    <div class="stat-card">
      <div class="stat-header"><span class="stat-label">Productos Activos</span><span class="stat-icon">📦</span></div>
      <div class="stat-value"><?= $totalProductos ?? 0 ?></div>
      <div class="stat-sub"><?= $totalCategorias ?? 0 ?> categorías</div>
    </div>
  </div>
</div>

<!-- Top productos vendidos -->
<div class="grid-2 mb-3">
  <div class="card">
    <div class="card-header"><h3>🏆 Top Productos Vendidos</h3><a href="<?= BASE_URL ?>/reporte/ranking" class="btn btn-sm btn-ghost">Ranking completo</a></div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Producto</th><th>Unidades</th><th>Ingresos</th></tr>
        </thead>
        <tbody>
          <?php if (!empty($topProductos)): ?>
            <?php foreach ($topProductos as $i => $p): ?>
            <tr>
              <td><span class="badge badge-orange"><?= $i + 1 ?></span></td>
              <td><strong><?= htmlspecialchars($p['nombreproducto']) ?></strong></td>
              <td><?= $p['unidades'] ?></td>
              <td class="text-orange font-bold">Bs <?= number_format($p['ingresos'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted" style="padding:24px">Sin ventas registradas</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Stock crítico -->
  <div class="card">
    <div class="card-header"><h3>⚠️ Estado del Inventario</h3></div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Producto</th><th>Categoría</th><th>Stock</th><th>Estado</th></tr>
        </thead>
        <tbody>
          <?php if (!empty($stockCritico)): ?>
            <?php foreach ($stockCritico as $p): ?>
            <tr>
              <td><strong><?= htmlspecialchars($p['nombreproducto']) ?></strong></td>
              <td class="text-secondary"><?= htmlspecialchars($p['nombrecat'] ?? '—') ?></td>
              <td><?= $p['stock'] ?></td>
              <td>
                <?php if ($p['stock'] == 0): ?>
                  <span class="badge badge-red">Sin stock</span>
                <?php else: ?>
                  <span class="badge badge-yellow">Bajo</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted" style="padding:24px">✅ Inventario en buen estado</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Ventas recientes -->
<div class="card">
  <div class="card-header">
    <h3>📋 Ventas Recientes</h3>
    <a href="<?= BASE_URL ?>/venta" class="btn btn-sm btn-ghost">Ver todas</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Cliente</th><th>Vendedor</th><th>Total</th><th>Fecha</th></tr>
      </thead>
      <tbody>
        <?php if (!empty($ultimasVentas)): ?>
          <?php foreach ($ultimasVentas as $v): ?>
          <tr>
            <td class="text-secondary">#<?= $v['idventa'] ?></td>
            <td><?= htmlspecialchars($v['cliente_nombre']) ?></td>
            <td class="text-secondary"><?= htmlspecialchars($v['vendedor'] ?? '—') ?></td>
            <td class="text-orange font-bold">Bs <?= number_format($v['total'], 2) ?></td>
            <td class="text-secondary"><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center text-muted" style="padding:24px">Sin ventas aún</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
