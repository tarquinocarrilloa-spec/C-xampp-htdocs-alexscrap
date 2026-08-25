<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › Productos</div>
    <h2>Productos</h2>
  </div>
  <div class="flex gap-2">
    <a href="<?= BASE_URL ?>/producto/galeria" class="btn btn-outline"><i class="bi bi-grid-3x3-gap-fill"></i> Galería de Productos</a>
    <?php if (in_array($rol, ['ADMIN', 'EMPLEADO'])): ?>
      <a href="<?= BASE_URL ?>/producto/crear" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo Producto</a>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($_SESSION['flash_error'])): ?>
  <div class="alert alert-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
  <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<!-- Buscador general de productos: escribe nombre, código, categoría o subcategoría -->
<div class="stock-search-box">
  <input type="text" id="stockSearchInput" class="search-white" placeholder="Buscar por nombre, código, categoría o subcategoría…" autocomplete="off">
  <button type="button" id="stockSearchClear" class="stock-search-clear">✕</button>
  <div id="stockSearchResults" class="stock-search-results"></div>
</div>

<?php if (!empty($categorias)): ?>
<div class="cat-chip-row">
  <a href="<?= BASE_URL ?>/producto" class="cat-chip active"><i class="bi bi-grid-fill"></i> Todas <span class="count"><?= array_sum(array_column($categorias, 'total_productos')) ?></span></a>
  <?php foreach ($categorias as $c): ?>
    <a href="<?= BASE_URL ?>/producto/categoria/<?= $c['idcategoria'] ?>" class="cat-chip">
      <?= htmlspecialchars($c['nombrecat']) ?> <span class="count"><?= $c['total_productos'] ?></span>
    </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th>
          <?php if (in_array($rol, ['ADMIN', 'EMPLEADO'])): ?><th></th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($productos)): ?>
          <?php foreach ($productos as $p):
            $estado = $p['stock'] == 0 ? 'cero' : ($p['stock'] <= $p['stock_minimo'] ? 'bajo' : 'ok');
            $estadoTxt = ['ok' => 'Disponible', 'bajo' => 'Stock crítico', 'cero' => 'Sin stock'][$estado];
          ?>
          <tr>
            <td>
              <div class="prod-cell">
                <?php if (!empty($p['imagen'])): ?>
                  <img class="prod-photo" src="<?= BASE_URL ?>/../assets/uploads/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="">
                <?php else: ?>
                  <div class="prod-photo-empty"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                <div>
                  <strong><?= htmlspecialchars($p['nombreproducto']) ?></strong>
                  <?php if ($p['marca']): ?><br><span class="text-muted small"><?= htmlspecialchars($p['marca']) ?></span><?php endif; ?>
                  <?php if ($p['codigo']): ?><span class="ssi-code"><?= htmlspecialchars($p['codigo']) ?></span><?php endif; ?>
                </div>
              </div>
            </td>
            <td class="text-secondary">
              <?= htmlspecialchars($p['nombrecat'] ?? '—') ?>
            </td>
            <td class="font-bold text-orange">Bs <?= number_format($p['precio'], 2) ?></td>
            <td><?= $p['stock'] ?> uds.</td>
            <td><span class="ssi-status st-<?= $estado ?>"><?= $estadoTxt ?></span></td>
            <?php if (in_array($rol, ['ADMIN', 'EMPLEADO'])): ?>
            <td class="td-actions">
              <a href="<?= BASE_URL ?>/producto/editar/<?= $p['idproducto'] ?>" class="btn btn-ghost btn-xs"><i class="bi bi-pencil-fill"></i></a>
              <a href="<?= BASE_URL ?>/producto/eliminar/<?= $p['idproducto'] ?>" class="btn btn-red btn-xs"
                 data-confirm="¿Eliminar «<?= htmlspecialchars($p['nombreproducto']) ?>»?"><i class="bi bi-trash-fill"></i></a>
            </td>
            <?php endif; ?>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center text-muted" style="padding:24px">Aún no hay productos registrados</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
