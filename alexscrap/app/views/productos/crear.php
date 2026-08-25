<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › <a href="<?= BASE_URL ?>/producto">Productos</a> › Nuevo</div>
    <h2>Nuevo Producto</h2>
  </div>
</div>

<?php if (!empty($_SESSION['flash_error'])): ?>
  <div class="alert alert-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
  <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <?php if (empty($categorias)): ?>
      <div class="alert alert-warning">Todavía no hay categorías creadas. Crea al menos una categoría antes de agregar productos.</div>
      <a href="<?= BASE_URL ?>/categoria/crear" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Crear categoría</a>
    <?php else: ?>
    <form method="POST" action="<?= BASE_URL ?>/producto/guardar" data-validate enctype="multipart/form-data">
      <div class="form-grid">
        <div class="full">
          <label style="display:block;font-size:12px;font-weight:600;color:var(--text2);margin-bottom:8px;">
            Foto del producto <span class="text-muted">(opcional — te ayuda a identificarlo en el buscador y el inventario)</span>
          </label>
          <img id="imgPreview" class="img-upload-preview" src="" alt="" style="display:none">
          <div id="imgPreviewEmpty" class="img-upload-preview"><i class="bi bi-image" style="font-size:28px"></i></div>
          <input type="file" class="form-control" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div class="form-group">
          <label for="codigo">Código / SKU <span class="text-muted">(identifica el producto — no puede repetirse)</span></label>
          <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Ej: CART-001">
        </div>
        <div class="form-group">
          <label for="nombreproducto">Nombre del producto</label>
          <input type="text" class="form-control" id="nombreproducto" name="nombreproducto" required
                 placeholder="Ej: Cartulina blanca">
        </div>

        <div class="form-group">
          <label for="idcategoria">Categoría</label>
          <select class="form-control" id="idcategoria" name="idcategoria" required>
            <option value="">— Seleccionar categoría —</option>
            <?php foreach ($categorias as $c): ?>
              <option value="<?= $c['idcategoria'] ?>"><?= htmlspecialchars($c['nombrecat']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="marca">Marca</label>
          <input type="text" class="form-control" id="marca" name="marca" placeholder="Ej: Norma, Faber-Castell...">
        </div>

        <div class="form-group">
          <label for="idproveedor">Proveedor</label>
          <select class="form-control" id="idproveedor" name="idproveedor" required>
            <option value="">— Selecciona un proveedor —</option>
            <?php foreach ($proveedores as $p): ?>
              <option value="<?= $p['idproveedor'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="precio_costo">Precio de costo (Bs)</label>
          <input type="number" class="form-control" id="precio_costo" name="precio_costo" step="0.01" min="0" data-type="nonneg" placeholder="0.00">
        </div>

        <div class="form-group">
          <label for="precio">Precio de venta (Bs)</label>
          <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0.01" required data-type="positive" placeholder="0.00">
        </div>
        <div class="form-group">
          <label for="stock">Stock inicial</label>
          <input type="number" class="form-control" id="stock" name="stock" min="0" value="0" data-type="nonneg">
        </div>

        <div class="form-group">
          <label for="stock_minimo">Stock mínimo (umbral de "stock crítico")</label>
          <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" min="0" value="5" data-type="nonneg">
        </div>
        <div class="form-group full">
          <label for="descripcion">Descripción</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
        </div>
      </div>

      <div class="flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar producto</button>
        <a href="<?= BASE_URL ?>/producto" class="btn btn-ghost">Cancelar</a>
      </div>
    </form>
    <?php endif; ?>
  </div>
</div>

<script>
document.getElementById('imagen').addEventListener('change', function() {
  const preview = document.getElementById('imgPreview');
  const empty = document.getElementById('imgPreviewEmpty');
  if (this.files && this.files[0]) {
    preview.src = URL.createObjectURL(this.files[0]);
    preview.style.display = 'block';
    empty.style.display = 'none';
  } else {
    preview.style.display = 'none';
    empty.style.display = 'flex';
  }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
