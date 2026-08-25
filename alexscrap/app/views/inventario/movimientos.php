<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/inventario">Inventario</a> / Movimientos</div>
    <h2><?= htmlspecialchars($producto['nombreproducto']) ?></h2>
  </div>
  <a href="<?= BASE_URL ?>/inventario" class="btn btn-outline">← Volver</a>
</div>

<div class="stats-grid mb-3" style="grid-template-columns:repeat(3,1fr)">
  <div class="stat-card blue">
    <div class="stat-icon">🏷️</div>
    <div>
      <div class="stat-label">Producto</div>
      <div class="stat-value" style="font-size:16px"><?= htmlspecialchars($producto['nombreproducto']) ?></div>
      <div class="stat-sub"><?= htmlspecialchars($producto['marca'] ?? '') ?></div>
    </div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon">📦</div>
    <div>
      <div class="stat-label">Stock Actual</div>
      <div class="stat-value"><?= $producto['stock'] ?></div>
      <div class="stat-sub">unidades</div>
    </div>
  </div>
  <div class="stat-card gold">
    <div class="stat-icon">💰</div>
    <div>
      <div class="stat-label">Precio Venta</div>
      <div class="stat-value" style="font-size:18px">Bs <?= number_format($producto['precio'], 2) ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>Historial de Movimientos</h3></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Fecha</th><th>Tipo</th><th>Cantidad</th><th>Stock Resultante</th><th>Referencia</th></tr>
      </thead>
      <tbody>
        <?php if (!empty($movimientos)): ?>
          <?php foreach ($movimientos as $m): ?>
          <tr>
            <td><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></td>
            <td>
              <?php
              $tipoCls = ['ENTRADA' => 'tipo-entrada', 'SALIDA' => 'tipo-salida', 'AJUSTE' => 'tipo-ajuste'][$m['tipo']] ?? '';
              $tipoIco = ['ENTRADA' => '📥', 'SALIDA' => '📤', 'AJUSTE' => '🔧'][$m['tipo']] ?? '';
              ?>
              <span class="<?= $tipoCls ?>"><?= $tipoIco ?> <?= $m['tipo'] ?></span>
            </td>
            <td>
              <?= $m['tipo'] === 'ENTRADA' ? '+' : '-' ?><?= $m['cantidad'] ?>
            </td>
            <td><?= $m['stockactual'] ?> uds.</td>
            <td><?= htmlspecialchars($m['referencia'] ?? '—') ?></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center text-muted" style="padding:32px">Sin movimientos</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
