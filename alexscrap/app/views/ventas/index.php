<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <h2>Tickets de Venta</h2>
  <a href="<?= BASE_URL ?>/venta/nueva" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva Venta</a>
</div>

<div class="stats-grid mb-3">
  <div class="stat-card">
    <div class="stat-header"><span class="stat-label">Ventas Hoy</span><span class="stat-icon"><i class="bi bi-cash-coin"></i></span></div>
    <div class="stat-value orange">Bs <?= number_format($ventasHoy, 2) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-header"><span class="stat-label">Este Mes</span><span class="stat-icon"><i class="bi bi-calendar3"></i></span></div>
    <div class="stat-value">Bs <?= number_format($ventasMes, 2) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-header"><span class="stat-label">Total Acumulado</span><span class="stat-icon"><i class="bi bi-graph-up-arrow"></i></span></div>
    <div class="stat-value blue">Bs <?= number_format($ventasTotal, 2) ?></div>
  </div>
</div>

<!-- Filtro: Todas / Por Unidad / Por Mayor -->
<div class="cat-chip-row">
  <button type="button" class="cat-chip active" data-filtro="todas"><i class="bi bi-grid-fill"></i> Todas</button>
  <button type="button" class="cat-chip" data-filtro="unidad"><i class="bi bi-box"></i> Por Unidad <span class="text-muted">(1–<?= VENTA_MAYOR_UMBRAL - 1 ?>)</span></button>
  <button type="button" class="cat-chip" data-filtro="mayor"><i class="bi bi-boxes"></i> Por Mayor <span class="text-muted">(<?= VENTA_MAYOR_UMBRAL ?>+)</span></button>
</div>

<div class="card">
  <div class="card-header">
    <h3>Historial de Tickets</h3>
    <input type="text" id="buscarTicket" class="search-white" style="max-width:220px"
           placeholder="Buscar N° de ticket…" oninput="filtrarTickets()">
  </div>
  <div class="table-wrap">
    <table id="tablaTickets">
      <thead>
        <tr><th>Ticket #</th><th>Cliente</th><th>Vendedor</th><th>Tipo</th><th>Total</th><th>Fecha</th><th></th></tr>
      </thead>
      <tbody>
        <?php if (!empty($ventas)): ?>
          <?php foreach ($ventas as $v): $esMayor = (int)($v['es_mayor'] ?? 0) === 1; ?>
          <tr data-ticket="<?= $v['idventa'] ?>" data-tipo="<?= $esMayor ? 'mayor' : 'unidad' ?>">
            <td><strong>#<?= $v['idventa'] ?></strong></td>
            <td><?= htmlspecialchars($v['cliente_nombre']) ?></td>
            <td><?= htmlspecialchars($v['vendedor']) ?></td>
            <td>
              <?php if ($esMayor): ?>
                <span class="badge badge-purple"><i class="bi bi-boxes"></i> Por Mayor</span>
              <?php else: ?>
                <span class="badge badge-blue"><i class="bi bi-box"></i> Por Unidad</span>
              <?php endif; ?>
            </td>
            <td><strong class="text-orange">Bs <?= number_format($v['total'], 2) ?></strong></td>
            <td class="text-secondary"><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
            <td>
              <a href="<?= BASE_URL ?>/venta/detalle/<?= $v['idventa'] ?>" class="btn btn-sm btn-ghost"><i class="bi bi-eye-fill"></i> Ver</a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr id="sinResultados"><td colspan="7" class="text-center text-muted" style="padding:32px">No hay tickets registrados</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    <p id="noEncontrado" class="text-center text-muted" style="padding:24px;display:none">No se encontró ningún ticket con ese filtro.</p>
  </div>
</div>

<script>
let filtroTipo = 'todas';
document.querySelectorAll('.cat-chip[data-filtro]').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.cat-chip[data-filtro]').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    filtroTipo = btn.dataset.filtro;
    filtrarTickets();
  });
});

function filtrarTickets() {
  const texto = document.getElementById('buscarTicket').value.trim().replace(/^#/, '');
  const rows = document.querySelectorAll('#tablaTickets tbody tr[data-ticket]');
  let visibles = 0;
  rows.forEach(r => {
    const okTexto = !texto || r.dataset.ticket.includes(texto);
    const okTipo  = filtroTipo === 'todas' || r.dataset.tipo === filtroTipo;
    const match = okTexto && okTipo;
    r.style.display = match ? '' : 'none';
    if (match) visibles++;
  });
  const noEnc = document.getElementById('noEncontrado');
  if (noEnc) noEnc.style.display = visibles === 0 ? '' : 'none';
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
