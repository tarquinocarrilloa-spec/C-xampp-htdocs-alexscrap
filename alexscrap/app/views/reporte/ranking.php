<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › <a href="<?= BASE_URL ?>/reporte">Reportes</a> › Ranking</div>
    <h2><i class="bi bi-trophy-fill" style="color:var(--gold)"></i> Ranking de Productos</h2>
  </div>
</div>

<div class="periodo-filtros">
  <?php $periodos = ['todo' => 'Todo el tiempo', 'hoy' => 'Hoy', 'semana' => 'Esta semana', 'mes' => 'Este mes', 'anio' => 'Este año']; ?>
  <?php foreach ($periodos as $key => $label): ?>
    <a href="<?= BASE_URL ?>/reporte/ranking?periodo=<?= $key ?>" class="cat-chip <?= $periodo === $key ? 'active' : '' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<div class="stats-grid mb-3">
  <div class="stat-card">
    <div class="stat-header"><span class="stat-label">Producto más vendido</span><span class="stat-icon"><i class="bi bi-award-fill"></i></span></div>
    <div class="stat-value" style="font-size:19px"><?= $masVendido ? htmlspecialchars($masVendido['nombreproducto']) : '—' ?></div>
    <div class="stat-sub"><?= $masVendido ? $masVendido['unidades'] . ' unidades vendidas' : 'Sin ventas en este período' ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-header"><span class="stat-label">Producto menos vendido</span><span class="stat-icon"><i class="bi bi-graph-down"></i></span></div>
    <div class="stat-value" style="font-size:19px"><?= $menosVendido ? htmlspecialchars($menosVendido['nombreproducto']) : '—' ?></div>
    <div class="stat-sub"><?= $menosVendido ? $menosVendido['unidades'] . ' unidades vendidas' : 'No hay suficientes datos' ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-header"><span class="stat-label">Total de unidades vendidas</span><span class="stat-icon"><i class="bi bi-boxes"></i></span></div>
    <div class="stat-value blue"><?= $totalVendido ?></div>
    <div class="stat-sub"><?= count($ranking) ?> productos distintos</div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header"><h3>Ranking completo</h3></div>
  <div class="table-wrap" style="max-height:520px;overflow-y:auto">
    <?php if (!empty($ranking)): ?>
      <?php $max = $ranking[0]['unidades']; ?>
      <?php foreach ($ranking as $i => $p): ?>
        <div class="rank-row">
          <div class="rank-pos"><?= $i + 1 ?></div>
          <?php if (!empty($p['imagen'])): ?>
            <img class="prod-photo" src="<?= BASE_URL ?>/../assets/uploads/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="">
          <?php else: ?>
            <div class="prod-photo-empty"><i class="bi bi-box-seam"></i></div>
          <?php endif; ?>
          <div class="rank-bar-wrap">
            <div class="flex" style="justify-content:space-between">
              <strong><?= htmlspecialchars($p['nombreproducto']) ?></strong>
              <span class="text-secondary"><?= $p['unidades'] ?> uds. · Bs <?= number_format($p['ingresos'], 2) ?></span>
            </div>
            <div class="rank-bar-bg"><div class="rank-bar-fill" style="width:<?= $max > 0 ? round($p['unidades'] / $max * 100) : 0 ?>%"></div></div>
          </div>
          <?php if ($p['unidades'] >= 50): ?><span class="badge badge-gold">🔥 50+</span><?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="text-center text-muted" style="padding:32px">Sin ventas registradas en este período</div>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($destacados50)): ?>
<div class="card">
  <div class="card-header"><h3><i class="bi bi-fire" style="color:var(--primary)"></i> Productos con 50+ unidades vendidas</h3></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Producto</th><th>Categoría</th><th>Vendidos</th></tr></thead>
      <tbody>
        <?php foreach ($destacados50 as $p): ?>
        <tr>
          <td><strong><?= htmlspecialchars($p['nombreproducto']) ?></strong></td>
          <td class="text-secondary"><?= htmlspecialchars($p['nombrecat'] ?? '—') ?></td>
          <td><span class="badge badge-gold"><?= $p['unidades'] ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
