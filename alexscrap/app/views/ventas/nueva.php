<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/venta">Ventas</a> / Nueva</div>
    <h2>Nuevo Ticket de Venta</h2>
  </div>
  <a href="<?= BASE_URL ?>/venta" class="btn btn-outline">← Volver</a>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= BASE_URL ?>/venta/guardar" id="formVenta" novalidate>

<div class="grid-2">
  <!-- Columna izquierda: buscar productos -->
  <div>
    <div class="card mb-3">
      <div class="card-header"><h3>🔍 Buscar Producto</h3></div>
      <div class="card-body">
        <div class="form-group">
          <label>Buscar por nombre o marca</label>
          <div class="autocomplete-wrap">
            <input type="text" id="buscar-producto" class="search-white"
                   placeholder="Escribe 2 o más caracteres… (nombre, marca o código)" autocomplete="off">
            <div class="autocomplete-list" id="autocomplete-list" style="display:none"></div>
          </div>
          <span class="small text-muted mt-1" style="display:block">Busca y haz clic para agregar al carrito</span>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3>👥 Cliente</h3></div>
      <div class="card-body">
        <div class="form-group">
          <label for="idcliente">Cliente <span class="required">*</span></label>
          <div style="display:flex;gap:8px;align-items:center">
            <select id="idcliente" name="idcliente" class="form-control" required style="flex:1">
              <option value="">— Seleccione un cliente —</option>
              <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['idcliente'] ?>"
                  <?= ($c['idcliente'] == ($_POST['idcliente'] ?? 0)) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?>
                <?php if ($c['telefono']): ?>(<?= htmlspecialchars($c['telefono']) ?>)<?php endif; ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="button" id="btn-nuevo-cliente" class="btn btn-primary"
                    title="Agregar nuevo cliente" style="flex-shrink:0;padding:10px 14px;">
              <i class="bi bi-person-plus-fill"></i>
            </button>
          </div>
        </div>
        <div class="form-group">
          <label for="observacion">Observación (opcional)</label>
          <textarea id="observacion" name="observacion" class="form-control" rows="2"
                    placeholder="Nota sobre la venta…"></textarea>
        </div>
      </div>
    </div>
  </div>

  <!-- Columna derecha: carrito -->
  <div>
    <div class="card">
      <div class="card-header"><h3>🛒 Carrito</h3></div>
      <div class="card-body" style="padding-bottom:0">
        <div id="carrito-empty" class="text-center text-muted" style="padding:32px 0">
          <p style="font-size:32px">🛒</p>
          <p>Busca productos para agregarlos aquí</p>
        </div>
        <div class="table-wrap">
          <table class="carrito-table">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="carrito-tbody"></tbody>
          </table>
        </div>
        <div id="carrito-hidden"></div>
      </div>
      <div class="carrito-total" style="margin:0;border-radius:0 0 10px 10px">
        <span class="total-label">TOTAL A COBRAR</span>
        <span class="total-value" id="carrito-total">Bs 0.00</span>
      </div>
    </div>

    <div class="mt-3 flex gap-2">
      <button type="submit" id="btn-guardar-venta"
              class="btn btn-green btn-lg" disabled>
        ✅ Confirmar Venta
      </button>
      <a href="<?= BASE_URL ?>/venta" class="btn btn-outline btn-lg">Cancelar</a>
    </div>
  </div>
</div>

</form>

<!-- ══ MODAL CLIENTE RÁPIDO (clases al estilo Bootstrap) ══ -->
<div id="modal-cliente" class="modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="bi bi-person-plus-fill"></i> Nuevo Cliente</h3>
        <button type="button" class="btn-close" id="mc-cancelar-x">✕</button>
      </div>
      <div class="modal-body">
        <div id="modal-error" class="alert alert-error" style="display:none"></div>
        <div class="form-grid">
          <div class="form-group">
            <label>Nombre <span style="color:var(--red)">*</span></label>
            <input id="mc-nombre" type="text" class="form-control" placeholder="Nombre">
          </div>
          <div class="form-group">
            <label>Apellido <span style="color:var(--red)">*</span></label>
            <input id="mc-apellido" type="text" class="form-control" placeholder="Apellido">
          </div>
          <div class="form-group full">
            <label>Teléfono</label>
            <input id="mc-telefono" type="text" class="form-control" placeholder="Opcional">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="mc-cancelar" class="btn btn-ghost">Cancelar</button>
        <button type="button" id="mc-guardar" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>

<script>
<?php if (!empty($productoPreseleccionado)): ?>
// Viene desde la Galería con "Vender este producto" — se agrega solo al cargar
window.addEventListener('DOMContentLoaded', () => {
  Carrito.add({
    idproducto: <?= (int) $productoPreseleccionado['idproducto'] ?>,
    nombreproducto: <?= json_encode($productoPreseleccionado['nombreproducto']) ?>,
    marca: <?= json_encode($productoPreseleccionado['marca'] ?? '') ?>,
    imagen_url: <?= $productoPreseleccionado['imagen'] ? json_encode(BASE_URL . '/../assets/uploads/productos/' . $productoPreseleccionado['imagen']) : 'null' ?>,
    precio: <?= (float) $productoPreseleccionado['precio'] ?>,
    stock: <?= (int) $productoPreseleccionado['stock'] ?>,
  });
});
<?php endif; ?>

// Validación antes de enviar
document.getElementById('formVenta').addEventListener('submit', function(e) {
  const cliente = document.getElementById('idcliente').value;
  if (!cliente) {
    e.preventDefault();
    alert('Por favor selecciona un cliente.');
    document.getElementById('idcliente').focus();
    return;
  }
  if (Carrito.items.length === 0) {
    e.preventDefault();
    alert('Agrega al menos un producto al carrito.');
    document.getElementById('buscar-producto').focus();
    return;
  }
  const btn = document.getElementById('btn-guardar-venta');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner"></span> Procesando…';
});

// ── Modal cliente rápido ──
const modal   = document.getElementById('modal-cliente');
const mcError = document.getElementById('modal-error');

document.getElementById('btn-nuevo-cliente').addEventListener('click', () => {
  document.getElementById('mc-nombre').value   = '';
  document.getElementById('mc-apellido').value = '';
  document.getElementById('mc-telefono').value = '';
  mcError.style.display = 'none';
  modal.classList.add('show');
  document.getElementById('mc-nombre').focus();
});

document.getElementById('mc-cancelar').addEventListener('click', () => {
  modal.classList.remove('show');
});
document.getElementById('mc-cancelar-x').addEventListener('click', () => {
  modal.classList.remove('show');
});

modal.addEventListener('click', (e) => {
  if (e.target === modal) modal.classList.remove('show');
});

document.getElementById('mc-guardar').addEventListener('click', async () => {
  const nombre   = document.getElementById('mc-nombre').value.trim();
  const apellido = document.getElementById('mc-apellido').value.trim();
  const telefono = document.getElementById('mc-telefono').value.trim();

  if (!nombre || !apellido) {
    mcError.textContent = 'Nombre y apellido son obligatorios.';
    mcError.style.display = 'block';
    return;
  }

  const btn = document.getElementById('mc-guardar');
  btn.disabled = true;
  btn.textContent = 'Guardando…';

  try {
    const res  = await fetch('<?= BASE_URL ?>/cliente/guardarRapido', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `nombre=${encodeURIComponent(nombre)}&apellido=${encodeURIComponent(apellido)}&telefono=${encodeURIComponent(telefono)}`
    });
    const data = await res.json();

    if (data.ok) {
      // Agregar al select y seleccionarlo
      const select = document.getElementById('idcliente');
      const opt    = new Option(nombre + ' ' + apellido, data.id, true, true);
      select.appendChild(opt);
      select.value = data.id;
      modal.classList.remove('show');
    } else {
      mcError.textContent = data.error || 'Error al guardar.';
      mcError.style.display = 'block';
    }
  } catch(err) {
    mcError.textContent = 'Error de conexión.';
    mcError.style.display = 'block';
  }

  btn.disabled = false;
  btn.textContent = 'Guardar';
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
