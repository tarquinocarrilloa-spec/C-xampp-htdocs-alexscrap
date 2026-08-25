<?php require_once __DIR__ . '/../layout/header.php'; ?>

<!-- Buscador de productos / stock: escribe nombre, código, categoría o subcategoría -->
<div class="stock-search-box">
  <input type="text" id="stockSearchInput" class="search-white" placeholder="Buscar producto por nombre, código o categoría… (ver stock disponible)" autocomplete="off">
  <button type="button" id="stockSearchClear" class="stock-search-clear">✕</button>
  <div id="stockSearchResults" class="stock-search-results"></div>
</div>

<!-- Stats -->
<div class="stats-grid mb-3">
  <div class="stat-card">
    <div class="stat-header">
      <span class="stat-label">Ventas Hoy</span>
      <span class="stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
    </div>
    <div class="stat-value orange">Bs <?= number_format($ventasHoy, 2) ?></div>
    <div class="stat-sub"><?= $numVentasHoy ?> transacciones</div>
  </div>
  <div class="stat-card">
    <div class="stat-header">
      <span class="stat-label">Ventas Este Mes</span>
      <span class="stat-icon"><i class="bi bi-calendar3"></i></span>
    </div>
    <div class="stat-value orange">Bs <?= number_format($ventasMes, 2) ?></div>
    <div class="stat-sub"><?= $numVentasMes ?> transacciones</div>
  </div>
  <div class="stat-card">
    <div class="stat-header">
      <span class="stat-label">Productos Totales</span>
      <span class="stat-icon"><i class="bi bi-box-seam"></i></span>
    </div>
    <div class="stat-value"><?= $totalProductos ?></div>
    <div class="stat-sub"><?= $totalCategorias ?> categorías</div>
  </div>
  <div class="stat-card">
    <div class="stat-header">
      <span class="stat-label">Stock Crítico</span>
      <span class="stat-icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
    </div>
    <div class="stat-value red"><?= count($stockBajos) + count($stockCero ?? []) ?></div>
    <div class="stat-sub"><?= count($stockCero ?? []) ?> sin stock · <?= count($stockBajos) ?> crítico</div>
  </div>
</div>

<div class="grid-2 mb-3">
  <!-- Últimas ventas -->
  <div class="card">
    <div class="card-header">
      <h3>Últimas Ventas</h3>
      <a href="<?= BASE_URL ?>/venta" class="btn btn-sm btn-ghost">Ver todas</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Cliente</th><th>Total</th><th>Fecha</th></tr>
        </thead>
        <tbody>
          <?php if (!empty($ultimasVentas)): ?>
            <?php foreach ($ultimasVentas as $v): ?>
            <tr>
              <td><?= htmlspecialchars($v['cliente_nombre']) ?></td>
              <td><strong class="text-orange">Bs <?= number_format($v['total'], 2) ?></strong></td>
              <td class="text-secondary"><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="3" class="text-center text-muted" style="padding:32px">
              <div style="font-size:30px;margin-bottom:8px"><i class="bi bi-cart-x"></i></div>
              Sin ventas aún
            </td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Top productos -->
  <div class="card">
    <div class="card-header">
      <h3>Top Productos Vendidos</h3>
      <a href="<?= BASE_URL ?>/reporte/ranking" class="btn btn-sm btn-ghost">Ver ranking</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th></th><th>Nombre</th><th>Ingresos</th></tr>
        </thead>
        <tbody>
          <?php if (!empty($topProductos)): ?>
            <?php foreach ($topProductos as $p): ?>
            <tr>
              <td><div class="prod-photo-empty" style="width:36px;height:36px;font-size:15px"><i class="bi bi-box-seam"></i></div></td>
              <td>
                <strong><?= htmlspecialchars($p['nombreproducto']) ?></strong>
                <?php if ($p['marca']): ?>
                  <br><span class="text-muted small"><?= htmlspecialchars($p['marca']) ?></span>
                <?php endif; ?>
              </td>
              <td class="text-orange">Bs <?= number_format($p['ingresos'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="3" class="text-center text-muted" style="padding:32px">
              <div style="font-size:30px;margin-bottom:8px"><i class="bi bi-box-seam"></i></div>
              Sin datos
            </td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Accesos rápidos -->
<div class="card mb-3">
  <div class="card-header"><h3>Accesos Rápidos</h3></div>
  <div class="card-body">
    <div class="flex flex-wrap gap-2">
      <a href="<?= BASE_URL ?>/venta/nueva" class="quick-btn orange">
        <i class="bi bi-plus-circle-fill" style="font-size:20px"></i> Nueva Venta
      </a>
      <a href="<?= BASE_URL ?>/producto/crear" class="quick-btn blue">
        <i class="bi bi-box-seam-fill" style="font-size:20px"></i> Agregar Producto
      </a>
      <a href="<?= BASE_URL ?>/cliente/crear" class="quick-btn green">
        <i class="bi bi-people-fill" style="font-size:20px"></i> Nuevo Cliente
      </a>
      <a href="<?= BASE_URL ?>/inventario" class="quick-btn purple">
        <i class="bi bi-clipboard-data-fill" style="font-size:20px"></i> Ver Inventario
      </a>
    </div>
  </div>
</div>

<!-- Tabla de productos recientes -->
<div class="card">
  <div class="card-header">
    <h3>Productos</h3>
    <a href="<?= BASE_URL ?>/producto/crear" class="btn btn-primary btn-sm">+ Agregar Producto</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>Categoría</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($productosRecientes)): ?>
          <?php foreach ($productosRecientes as $p):
            $estado = $p['stock'] == 0 ? 'cero' : ($p['stock'] <= $p['stock_minimo'] ? 'bajo' : 'ok');
            $estadoTxt = ['ok' => 'Disponible', 'bajo' => 'Stock crítico', 'cero' => 'Sin stock'][$estado];
          ?>
          <tr>
            <td>
              <div class="prod-cell">
                <?php if (!empty($p['imagen'])): ?>
                  <img class="prod-photo" src="<?= BASE_URL ?>/../assets/uploads/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="">
                <?php else: ?>
                  <div class="prod-photo-empty"><i class="bi bi-palette2"></i></div>
                <?php endif; ?>
                <strong><?= htmlspecialchars($p['nombreproducto']) ?></strong>
              </div>
            </td>
            <td class="text-secondary"><?= htmlspecialchars($p['nombrecat'] ?? '—') ?></td>
            <td class="text-orange font-bold">Bs <?= number_format($p['precio'], 2) ?></td>
            <td><?= $p['stock'] ?></td>
            <td><span class="ssi-status st-<?= $estado ?>"><?= $estadoTxt ?></span></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center text-muted" style="padding:24px">Sin productos aún</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
