<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/auth/login'); exit;
}
$rol    = $_SESSION['rol']    ?? 'VENDEDOR';
$nombre = $_SESSION['nombre'] ?? 'Usuario';
$initials = strtoupper(substr($nombre, 0, 1));

// Stock crítico para TODOS los roles — se muestra en topbar
require_once __DIR__ . '/../../models/Producto.php';
$_prod = new Producto();
$_stockBajos = $_prod->conStockBajo();
$_stockCero  = $_prod->conStockCero();
$_totalAlertas = count($_stockBajos) + count($_stockCero);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'ScrapArte') ?> — ScrapArte Bolivia</title>

<!-- Bootstrap 5 (grilla / utilidades / componentes base) — la marca lo
     retiñe encima en scraparte.css, que se carga después -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/../assets/css/scraparte.css">
<link rel="icon" href="<?= BASE_URL ?>/../assets/img/logo.png">

<script>const BASE_URL = '<?= BASE_URL ?>';</script>
<script>
// Aplicar el tema guardado ANTES de pintar la página (evita parpadeo)
(function() {
  try {
    if (localStorage.getItem('scraparte-theme') === 'light') {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  } catch (e) {}
})();
</script>
</head>
<body>
<div class="app-layout">

<!-- ── SIDEBAR ── -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="<?= BASE_URL ?>/../assets/img/logo.png" alt="ScrapArte" class="brand-logo">
    <div>
      <h1>Scrap<span>Arte</span></h1>
      <p>Sistema de Gestión</p>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section">
      <a href="<?= BASE_URL ?>/dashboard"
         class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-house-door-fill"></i></span> Dashboard
        <?php if ($_totalAlertas > 0): ?>
          <span class="nav-badge"><?= $_totalAlertas ?></span>
        <?php endif; ?>
      </a>
    </div>

    <?php if (in_array($rol, ['ADMIN', 'EMPLEADO'])): ?>
    <div class="nav-section">
      <div class="nav-section-title">Inventario</div>
      <a href="<?= BASE_URL ?>/producto"
         class="nav-link <?= ($activeMenu ?? '') === 'producto' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-box-seam-fill"></i></span> Productos
      </a>
      <a href="<?= BASE_URL ?>/producto/galeria" class="nav-link">
        <span class="nav-icon"><i class="bi bi-grid-3x3-gap-fill"></i></span> Galería
      </a>
      <a href="<?= BASE_URL ?>/inventario"
         class="nav-link <?= ($activeMenu ?? '') === 'inventario' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-clipboard-data-fill"></i></span> Inventario
      </a>
      <a href="<?= BASE_URL ?>/categoria"
         class="nav-link <?= ($activeMenu ?? '') === 'categoria' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-tag-fill"></i></span> Categorías
      </a>
      <a href="<?= BASE_URL ?>/proveedor"
         class="nav-link <?= ($activeMenu ?? '') === 'proveedor' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-truck"></i></span> Proveedores
      </a>
    </div>
    <?php endif; ?>

    <?php if ($rol === 'VENDEDOR'): ?>
    <div class="nav-section">
      <div class="nav-section-title">Catálogo</div>
      <a href="<?= BASE_URL ?>/producto"
         class="nav-link <?= ($activeMenu ?? '') === 'producto' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-box-seam-fill"></i></span> Ver Productos
      </a>
    </div>
    <?php endif; ?>

    <div class="nav-section">
      <div class="nav-section-title">Ventas</div>
      <a href="<?= BASE_URL ?>/venta"
         class="nav-link <?= ($activeMenu ?? '') === 'venta' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-cart-fill"></i></span> <?= $rol === 'VENDEDOR' ? 'Mis Ventas' : 'Ventas' ?>
      </a>
      <a href="<?= BASE_URL ?>/venta/nueva"
         class="nav-link">
        <span class="nav-icon"><i class="bi bi-plus-circle-fill"></i></span> Nueva Venta
      </a>
      <a href="<?= BASE_URL ?>/cliente"
         class="nav-link <?= ($activeMenu ?? '') === 'cliente' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-people-fill"></i></span> Clientes
      </a>
    </div>

    <?php if ($rol === 'ADMIN'): ?>
    <div class="nav-section">
      <div class="nav-section-title">Administración</div>
      <a href="<?= BASE_URL ?>/usuario"
         class="nav-link <?= ($activeMenu ?? '') === 'usuario' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-person-badge-fill"></i></span> Usuarios
      </a>
      <a href="<?= BASE_URL ?>/reporte"
         class="nav-link <?= ($activeMenu ?? '') === 'reporte' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-graph-up-arrow"></i></span> Reportes
      </a>
      <a href="<?= BASE_URL ?>/reporte/ranking"
         class="nav-link <?= ($activeMenu ?? '') === 'ranking' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-trophy-fill"></i></span> Ranking
      </a>
    </div>
    <?php endif; ?>

    <div class="nav-section">
      <div class="nav-section-title">Sistema</div>
      <a href="<?= BASE_URL ?>/ayuda"
         class="nav-link <?= ($activeMenu ?? '') === 'ayuda' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="bi bi-question-circle-fill"></i></span> Manual / Ayuda
      </a>
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?= $initials ?></div>
      <div class="sidebar-user-info">
        <div class="user-name"><?= htmlspecialchars($nombre) ?></div>
        <div class="user-role"><?= $rol ?></div>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/auth/logout" class="btn-logout">
      <span><i class="bi bi-box-arrow-right"></i></span> Cerrar sesión
    </a>
  </div>
</aside>

<!-- ── MAIN ── -->
<div class="main-content">
  <header class="topbar">
    <div class="flex gap-2">
      <button type="button" class="navbar-toggler" id="sidebarToggle" title="Menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <h2><?= htmlspecialchars($pageTitle ?? 'ScrapArte') ?></h2>
    </div>
    <div class="topbar-right">
      <!-- Toggle modo claro/oscuro -->
      <button type="button" class="theme-toggle" id="themeToggleBtn" title="Cambiar tema">🌙</button>
      <!-- Notification bell — ALL roles -->
      <a href="<?= BASE_URL ?>/dashboard" class="notif-bell" title="Alertas de stock">
        <i class="bi bi-bell-fill"></i>
        <?php if ($_totalAlertas > 0): ?>
          <span class="notif-count"><?= $_totalAlertas ?></span>
        <?php endif; ?>
      </a>
      <span class="topbar-date" id="topbar-date"></span>
    </div>
  </header>

  <!-- Stock alerts para TODOS los roles -->
  <?php if (!empty($_stockCero)): ?>
  <div class="no-print" style="padding: 0 28px; padding-top: 16px;">
    <div class="stock-cero-banner">
      <span style="font-size:22px"><i class="bi bi-x-octagon-fill"></i></span>
      <div>
        <h4>Productos SIN STOCK — Atención <?= $rol ?></h4>
        <ul>
          <?php foreach ($_stockCero as $p): ?>
            <li><?= htmlspecialchars($p['nombreproducto']) ?>
              <?php if ($p['marca']): ?>(<?= htmlspecialchars($p['marca']) ?>)<?php endif; ?>
              — <strong>0 unidades</strong></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if (!empty($_stockBajos)): ?>
  <div class="no-print" style="padding: 0 28px; <?= empty($_stockCero) ? 'padding-top:16px;' : '' ?>">
    <div class="stock-alert-banner">
      <span style="font-size:22px"><i class="bi bi-exclamation-triangle-fill"></i></span>
      <div>
        <h4>Stock crítico (bajo el mínimo configurado) — Aviso para <?= $rol ?></h4>
        <ul>
          <?php foreach ($_stockBajos as $p): ?>
            <li><?= htmlspecialchars($p['nombreproducto']) ?>
              <?php if ($p['marca']): ?>(<?= htmlspecialchars($p['marca']) ?>)<?php endif; ?>
              — <strong><?= $p['stock'] ?> unidades</strong></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="page-body">
