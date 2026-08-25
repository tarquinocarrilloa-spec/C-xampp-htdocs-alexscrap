<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header mb-3">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › Manual de Usuario</div>
    <h2>Manual de Usuario — ScrapArte Bolivia</h2>
  </div>
</div>

<div class="help-section">
  <h3>📖 ¿Qué es ScrapArte Bolivia?</h3>
  <p>ScrapArte es el sistema web de gestión de ventas e inventario diseñado específicamente para la Librería Scrap Arte Bolivia. Permite registrar ventas, controlar el inventario de productos (con foto, código y categoría), gestionar clientes y proveedores, y generar reportes y rankings del negocio.</p>
</div>

<div class="grid-2">
  <div class="help-section">
    <h3>🏠 Dashboard</h3>
    <ul>
      <li>Muestra el resumen diario y mensual de ventas.</li>
      <li>Buscador rápido: escribe nombre, código o categoría y ve al instante si un producto está disponible, en stock crítico o sin stock.</li>
      <li>Indica los productos con stock crítico (para todos los roles).</li>
      <li>El ícono 🔔 en la barra superior muestra alertas de stock.</li>
    </ul>
  </div>

  <div class="help-section">
    <h3>📦 Productos e Inventario</h3>
    <ul>
      <li><strong>Agregar producto:</strong> Ir a Productos → Nuevo Producto. Puedes subir una foto, un código propio y elegir su categoría y subcategoría.</li>
      <li><strong>Stock mínimo:</strong> cada producto tiene su propio umbral de "stock crítico" (por defecto 5, pero se puede cambiar al crear o editar el producto).</li>
      <li><strong>Movimientos de stock:</strong> en Inventario se registran <em>entradas</em> (compras, reposición), <em>salidas</em> (mermas, daños) y <em>ajustes</em> (fijar el stock exacto tras un conteo físico).</li>
      <li>El buscador de Inventario muestra foto, categoría, stock y estado de cada producto.</li>
      <li><strong>Todo es automático:</strong> al dar de alta un producto con stock inicial se genera solo una Entrada; al vender, una Salida. El módulo de Inventario es para correcciones (ajustes, mermas, reposiciones), no hace falta duplicar nada a mano.</li>
      <li>Desde <strong>Productos → Galería</strong> puedes ver el catálogo en tarjetas grandes con foto, buscar y saltar directo a vender un producto.</li>
    </ul>
  </div>

  <div class="help-section">
    <h3>🛒 Ventas</h3>
    <ul>
      <li>Ir a <strong>Nueva Venta</strong> para registrar una venta.</li>
      <li>Buscar el cliente o registrar uno nuevo con el botón "+".</li>
      <li>Agregar productos al carrito buscando por nombre, marca o código.</li>
      <li>La cantidad se puede escribir a mano o ajustar con los botones +/-; nunca deja superar el stock disponible.</li>
      <li>Confirmar la venta para que el stock se descuente automáticamente y el estado (Disponible / Stock crítico / Sin stock) se actualice solo.</li>
      <li>Cada venta queda etiquetada sola como <strong>Por Unidad</strong> (1–9) o <strong>Por Mayor</strong> (10+) según la cantidad — se puede filtrar el historial por tipo.</li>
    </ul>
  </div>

  <div class="help-section">
    <h3>🏷️ Categorías</h3>
    <ul>
      <li><strong>Categorías</strong> (ej: Pinturas, Papeles y Cartulinas) se administran en el menú "Categorías": crear, editar, activar/desactivar y buscar por nombre.</li>
      <li>No se pueden crear dos categorías con el mismo nombre — el sistema avisa si ya existe.</li>
      <li>Cada producto pertenece a una sola categoría, elegida de una lista desplegable al crearlo o editarlo.</li>
      <li>Una categoría con productos asociados no se puede eliminar (para no dejar productos sin categoría) — se puede desactivar en su lugar.</li>
      <li>Permiten filtrar productos y generar reportes por tipo.</li>
    </ul>
  </div>

  <div class="help-section">
    <h3>👥 Clientes y Proveedores</h3>
    <ul>
      <li>Registrar clientes para asociar las ventas.</li>
      <li>Los proveedores se asignan a los productos para saber su origen.</li>
      <li>Se puede registrar teléfono, email y dirección de cada uno.</li>
    </ul>
  </div>

  <div class="help-section">
    <h3>👤 Usuarios y Roles</h3>
    <ul>
      <li><strong>ADMIN:</strong> Acceso completo al sistema, incluyendo Reportes y Ranking.</li>
      <li><strong>EMPLEADO:</strong> Gestión de inventario, productos, categorías y subcategorías.</li>
      <li><strong>VENDEDOR:</strong> Registro de ventas y consulta de productos.</li>
      <li>Las alertas de stock crítico se muestran a todos los roles.</li>
    </ul>
  </div>
</div>

<div class="help-section">
  <h3>⚠️ Alertas de Stock Crítico</h3>
  <p>El sistema notifica automáticamente a <strong>todos los usuarios</strong> (administradores, empleados y vendedores) cuando:</p>
  <ul style="margin-top:10px">
    <li>Un producto llega a <strong>0 unidades</strong> — alerta roja en la parte superior ("Sin stock").</li>
    <li>Un producto queda por debajo de su <strong>stock mínimo configurado</strong> — alerta ámbar ("Stock crítico").</li>
    <li>El ícono de campana 🔔 en la barra superior muestra el total de alertas activas.</li>
  </ul>
</div>

<div class="help-section">
  <h3>📈 Reportes y 🏆 Ranking</h3>
  <p>Los administradores pueden acceder a Reportes y Ranking desde el menú lateral:</p>
  <ul style="margin-top:10px">
    <li>Resumen de ventas del día, mes y total acumulado.</li>
    <li><strong>Ranking de productos:</strong> más vendido, menos vendido, total de unidades y filtros por período (hoy, semana, mes, año, todo).</li>
    <li>Productos con 50 o más unidades vendidas, destacados aparte.</li>
    <li>Estado del inventario y productos críticos.</li>
    <li>Historial de ventas recientes con detalle de vendedor.</li>
  </ul>
</div>

<div class="help-section">
  <h3>🔧 Soporte Técnico</h3>
  <p>Para soporte técnico, consulte al administrador del sistema o al desarrollador responsable del proyecto. Este sistema fue desarrollado como proyecto de grado para el Instituto Tecnológico Marcelo Quiroga Santa Cruz — Carrera de Sistemas Informáticos.</p>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
