<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › <a href="<?= BASE_URL ?>/producto">Productos</a> › Galería</div>
    <h2><i class="bi bi-grid-3x3-gap-fill"></i> Galería de Productos</h2>
  </div>
  <a href="<?= BASE_URL ?>/producto" class="btn btn-outline"><i class="bi bi-list-ul"></i> Ver como lista</a>
</div>

<div class="gallery-toolbar">
  <div class="stock-search-box" style="margin-bottom:0">
    <input type="text" id="galeriaBuscar" class="search-white" placeholder="Buscar por nombre, código o categoría…" autocomplete="off">
  </div>
</div>

<?php if (empty($productos)): ?>
  <div class="gallery-empty"><i class="bi bi-inboxes" style="font-size:40px"></i><p class="mt-1">Aún no hay productos registrados.</p></div>
<?php else: ?>
<div class="gallery-grid" id="galeriaGrid">
  <?php foreach ($productos as $p):
    $estado = $p['estado'];
    $estadoTxt = ['ok' => 'Disponible', 'bajo' => 'Stock crítico', 'cero' => 'Sin stock'][$estado];
    $badgeCls = ['ok' => 'st-ok', 'bajo' => 'st-bajo', 'cero' => 'st-cero'][$estado];
    $buscable = mb_strtolower($p['nombreproducto'] . ' ' . ($p['codigo'] ?? '') . ' ' . ($p['nombrecat'] ?? ''));
  ?>
  <div class="gallery-card" data-search="<?= htmlspecialchars($buscable) ?>" data-id="<?= $p['idproducto'] ?>">
    <div class="gallery-card-img-wrap">
      <?php if (!empty($p['imagen'])): ?>
        <img src="<?= BASE_URL ?>/../assets/uploads/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="">
      <?php else: ?>
        <div class="gallery-card-img-empty"><i class="bi bi-palette2"></i></div>
      <?php endif; ?>
      <span class="gallery-card-status ssi-status <?= $badgeCls ?>"><?= $estadoTxt ?></span>
    </div>
    <div class="gallery-card-body">
      <h4><?= htmlspecialchars($p['nombreproducto']) ?></h4>
      <div class="gallery-card-cat"><?= htmlspecialchars($p['nombrecat'] ?? '—') ?></div>
      <div class="gallery-card-desc"><?= htmlspecialchars($p['descripcion'] ?: 'Sin descripción.') ?></div>
      <div class="gallery-card-foot">
        <span class="gallery-card-price">Bs <?= number_format($p['precio'], 2) ?></span>
        <span class="gallery-card-stock"><?= $p['stock'] ?> uds.</span>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<p id="galeriaSinResultados" class="gallery-empty" style="display:none"><i class="bi bi-search" style="font-size:32px"></i><br>No se encontró ningún producto.</p>
<?php endif; ?>

<!-- Modal de detalle -->
<div id="modalDetalle" class="modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h3 id="mdNombre">Producto</h3>
        <button type="button" class="btn-close" id="mdCerrar">✕</button>
      </div>
      <div class="modal-body">
        <div class="gallery-detail">
          <div id="mdImgWrap"></div>
          <div>
            <div class="mb-2"><span id="mdEstado" class="ssi-status"></span></div>
            <div class="text-secondary mb-2" id="mdCat" style="font-size:13px"></div>
            <p id="mdDesc" class="text-secondary mb-3" style="font-size:13.5px;line-height:1.6"></p>
            <div class="flex gap-2 mb-2" style="justify-content:space-between">
              <span class="gallery-card-price" id="mdPrecio" style="font-size:24px"></span>
              <span class="text-muted" id="mdStock"></span>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" id="mdCerrar2">Cerrar</button>
        <a href="#" id="mdVender" class="btn btn-primary"><i class="bi bi-cart-plus-fill"></i> Vender este producto</a>
      </div>
    </div>
  </div>
</div>

<script>
const PRODUCTOS_GALERIA = <?= json_encode(array_map(function($p) {
  return [
    'id' => $p['idproducto'],
    'nombre' => $p['nombreproducto'],
    'desc' => $p['descripcion'] ?: 'Sin descripción.',
    'cat' => $p['nombrecat'] ?? '—',
    'precio' => number_format($p['precio'], 2),
    'stock' => $p['stock'],
    'estado' => $p['estado'],
    'imagen' => $p['imagen'] ? BASE_URL . '/../assets/uploads/productos/' . $p['imagen'] : null,
  ];
}, $productos), JSON_UNESCAPED_UNICODE) ?>;

// ---- Buscador de la galería ----
const gInput = document.getElementById('galeriaBuscar');
const gCards = document.querySelectorAll('.gallery-card');
if (gInput) {
  gInput.addEventListener('input', () => {
    const q = gInput.value.trim().toLowerCase();
    let visibles = 0;
    gCards.forEach(c => {
      const match = !q || c.dataset.search.includes(q);
      c.style.display = match ? '' : 'none';
      if (match) visibles++;
    });
    const sinRes = document.getElementById('galeriaSinResultados');
    if (sinRes) sinRes.style.display = visibles === 0 ? '' : 'none';
  });
}

// ---- Efecto 3D: la tarjeta sigue el mouse (tilt suave) ----
gCards.forEach(card => {
  card.addEventListener('mousemove', (e) => {
    const r = card.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width - 0.5;
    const y = (e.clientY - r.top) / r.height - 0.5;
    card.style.transform = `perspective(800px) rotateY(${x * 10}deg) rotateX(${-y * 10}deg) translateY(-6px) scale(1.02)`;
  });
  card.addEventListener('mouseleave', () => { card.style.transform = ''; });
  card.addEventListener('click', () => abrirDetalle(card.dataset.id));
});

// ---- Modal de detalle ----
const estadoTxt = { ok: 'Disponible', bajo: 'Stock crítico', cero: 'Sin stock' };
function abrirDetalle(id) {
  const p = PRODUCTOS_GALERIA.find(x => String(x.id) === String(id));
  if (!p) return;
  document.getElementById('mdNombre').textContent = p.nombre;
  document.getElementById('mdCat').textContent = p.cat;
  document.getElementById('mdDesc').textContent = p.desc;
  document.getElementById('mdPrecio').textContent = 'Bs ' + p.precio;
  document.getElementById('mdStock').textContent = p.stock + ' unidades en stock';
  const est = document.getElementById('mdEstado');
  est.textContent = estadoTxt[p.estado];
  est.className = 'ssi-status st-' + p.estado;
  document.getElementById('mdImgWrap').innerHTML = p.imagen
    ? `<img class="gallery-detail-img" src="${p.imagen}" alt="">`
    : `<div class="gallery-detail-img-empty"><i class="bi bi-palette2"></i></div>`;
  document.getElementById('mdVender').href = BASE_URL + '/venta/nueva?producto=' + p.id;
  document.getElementById('modalDetalle').classList.add('show');
}
document.getElementById('mdCerrar').addEventListener('click', () => document.getElementById('modalDetalle').classList.remove('show'));
document.getElementById('mdCerrar2').addEventListener('click', () => document.getElementById('modalDetalle').classList.remove('show'));
document.getElementById('modalDetalle').addEventListener('click', (e) => {
  if (e.target.id === 'modalDetalle') e.currentTarget.classList.remove('show');
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
