  </div><!-- /page-body -->
</div><!-- /main-content -->
</div><!-- /app-layout -->

<!-- Toast container for stock alerts -->
<div class="toast-container no-print" id="toastContainer"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/../assets/js/app.js"></script>
<script>
// Fecha en topbar
const d = new Date();
const opts = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
const el = document.getElementById('topbar-date');
if (el) el.textContent = d.toLocaleDateString('es-BO', opts);

// Menú lateral en móvil
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarEl = document.getElementById('sidebar');
if (sidebarToggle && sidebarEl) {
  sidebarToggle.addEventListener('click', () => sidebarEl.classList.toggle('open'));
  document.addEventListener('click', (e) => {
    if (window.innerWidth > 860) return;
    if (!sidebarEl.contains(e.target) && !sidebarToggle.contains(e.target)) {
      sidebarEl.classList.remove('open');
    }
  });
}

// Toast notification function
function showToast(title, msg, type = 'warning') {
  const icons = { warning: '⚠️', error: '🚫', success: '✅' };
  const tc = document.getElementById('toastContainer');
  const t = document.createElement('div');
  t.className = 'toast toast-' + type;
  t.innerHTML = `<span class="toast-icon">${icons[type]}</span>
    <div class="toast-body">
      <div class="toast-title">${title}</div>
      <div class="toast-msg">${msg}</div>
    </div>`;
  tc.appendChild(t);
  setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity 0.4s'; setTimeout(() => t.remove(), 400); }, 5000);
}

// Show stock alert toasts on page load
<?php
require_once __DIR__ . '/../../models/Producto.php';
$_p2 = new Producto();
$_sc = $_p2->conStockCero();
$_sb = $_p2->conStockBajo();
if (!empty($_sc)): ?>
showToast('Productos sin stock', '<?= count($_sc) ?> producto(s) sin existencia. Contactar a proveedor.', 'error');
<?php endif; ?>
<?php if (!empty($_sb)): ?>
showToast('Stock crítico', '<?= count($_sb) ?> producto(s) por debajo de su mínimo.', 'warning');
<?php endif; ?>

// Limpiar toasts al imprimir
window.addEventListener('beforeprint', function() {
  const tc = document.getElementById('toastContainer');
  if (tc) tc.innerHTML = '';
});
</script>
</body>
</html>
