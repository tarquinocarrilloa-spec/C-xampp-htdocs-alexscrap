<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › Inventario</div>
    <h2>Inventario</h2>
  </div>
</div>

<?php if (!empty($_SESSION['flash_ok'])): ?>
  <div class="alert alert-success" data-dismiss="4000"><?= htmlspecialchars($_SESSION['flash_ok']) ?></div>
  <?php unset($_SESSION['flash_ok']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
  <div class="alert alert-error" data-dismiss="6000"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
  <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<!-- Buscador propio del módulo de Inventario -->
<div class="stock-search-box">
  <input type="text" id="stockSearchInput" class="search-white" placeholder="Buscar producto por nombre, código o categoría…" autocomplete="off">
  <button type="button" id="stockSearchClear" class="stock-search-clear">✕</button>
  <div id="stockSearchResults" class="stock-search-results"></div>
</div>

<div class="grid-2 mb-3">
  <div class="card">
    <div class="card-header"><h3><i class="bi bi-arrow-left-right"></i> Registrar movimiento de stock</h3></div>
    <div class="card-body">
      <form method="POST" action="<?= BASE_URL ?>/inventario/movimiento" data-validate>
        <div class="form-group">
          <label>Tipo de movimiento</label>
          <div class="flex gap-2" style="flex-wrap:wrap">
            <label class="btn btn-outline btn-sm" style="cursor:pointer">
              <input type="radio" name="tipo" value="ENTRADA" checked style="margin-right:6px"> Entrada
            </label>
            <label class="btn btn-outline btn-sm" style="cursor:pointer">
              <input type="radio" name="tipo" value="SALIDA" style="margin-right:6px"> Salida
            </label>
            <label class="btn btn-outline btn-sm" style="cursor:pointer">
              <input type="radio" name="tipo" value="AJUSTE" style="margin-right:6px"> Ajuste (fijar stock exacto)
            </label>
          </div>
        </div>
        <div class="form-group">
          <label for="idproducto">Producto</label>
          <select class="form-control" id="idproducto" name="idproducto" required>
            <option value="">— Selecciona un producto —</option>
            <?php foreach ($productos as $p): ?>
              <option value="<?= $p['idproducto'] ?>" data-stock="<?= $p['stock'] ?>">
                <?= htmlspecialchars($p['nombreproducto']) ?> (stock actual: <?= $p['stock'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label id="cantidadLabel" for="cantidad">Cantidad</label>
          <input type="number" class="form-control" id="cantidad" name="cantidad" min="0" required data-type="nonneg">
        </div>
        <div class="form-group">
          <label for="referencia">Referencia / motivo (opcional)</label>
          <input type="text" class="form-control" id="referencia" name="referencia" placeholder="Ej: Compra a proveedor, producto dañado, conteo físico…">
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Registrar</button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3><i class="bi bi-clock-history"></i> Últimos movimientos</h3></div>
    <div class="table-wrap" style="max-height:420px;overflow-y:auto">
      <table>
        <thead><tr><th>Producto</th><th>Tipo</th><th>Cant.</th><th>Stock resultante</th><th>Usuario</th><th>Fecha</th></tr></thead>
        <tbody>
          <?php if (!empty($movimientos)): ?>
            <?php foreach ($movimientos as $m):
              $badgeCls = ['ENTRADA' => 'badge-green', 'SALIDA' => 'badge-red', 'AJUSTE' => 'badge-blue'][$m['tipo']] ?? 'badge-gray';
            ?>
            <tr>
              <td><strong><?= htmlspecialchars($m['nombreproducto'] ?? '—') ?></strong></td>
              <td><span class="badge <?= $badgeCls ?>"><?= $m['tipo'] ?></span></td>
              <td><?= $m['cantidad'] > 0 ? '+' : '' ?><?= $m['cantidad'] ?></td>
              <td><?= $m['stockactual'] ?></td>
              <td class="text-secondary small"><?= htmlspecialchars($m['usuario_nombre'] ?? '—') ?></td>
              <td class="text-secondary small"><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-center text-muted" style="padding:24px">Sin movimientos registrados</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3><i class="bi bi-box-seam"></i> Catálogo completo</h3></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Producto</th><th>Categoría</th><th>Stock</th><th>Mínimo</th><th>Estado</th></tr></thead>
      <tbody>
        <?php foreach ($productos as $p): ?>
        <tr>
          <td>
            <div class="prod-cell">
              <?php if (!empty($p['imagen'])): ?>
                <img class="prod-photo" src="<?= BASE_URL ?>/../assets/uploads/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="">
              <?php else: ?>
                <div class="prod-photo-empty"><i class="bi bi-image"></i></div>
              <?php endif; ?>
              <strong><?= htmlspecialchars($p['nombreproducto']) ?></strong>
            </div>
          </td>
          <td class="text-secondary"><?= htmlspecialchars($p['nombrecat'] ?? '—') ?></td>
          <td><?= $p['stock'] ?></td>
          <td class="text-muted"><?= $p['stock_minimo'] ?></td>
          <td><span class="ssi-status st-<?= $p['estado'] ?>"><?= ['ok'=>'Disponible','bajo'=>'Stock crítico','cero'=>'Sin stock'][$p['estado']] ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// Ajustar el formulario según el tipo de movimiento elegido
const radiosTipo = document.querySelectorAll('input[name="tipo"]');
const cantidadLabel = document.getElementById('cantidadLabel');
radiosTipo.forEach(r => r.addEventListener('change', () => {
  cantidadLabel.textContent = r.value === 'AJUSTE' && r.checked ? 'Nuevo stock exacto' : 'Cantidad';
}));
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
