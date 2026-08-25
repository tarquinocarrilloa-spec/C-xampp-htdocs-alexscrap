<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › <a href="<?= BASE_URL ?>/producto">Productos</a> › Editar</div>
    <h2>Editar Producto</h2>
  </div>
</div>

<?php if (!empty($_SESSION['flash_error'])): ?>
  <div class="alert alert-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
  <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="POST" action="<?= BASE_URL ?>/producto/actualizar/<?= $producto['idproducto'] ?>" data-validate enctype="multipart/form-data">
      <div class="form-grid">
        <div class="full">
          <label style="display:block;font-size:12px;font-weight:600;color:var(--text2);margin-bottom:8px;">
            Foto del producto <span class="text-muted">(deja vacío para conservar la actual)</span>
          </label>
          <?php if (!empty($producto['imagen'])): ?>
            <img id="imgPreview" class="img-upload-preview" src="<?= BASE_URL ?>/../assets/uploads/productos/<?= htmlspecialchars($producto['imagen']) ?>" alt="">
            <div id="imgPreviewEmpty" class="img-upload-preview" style="display:none"><i class="bi bi-image" style="font-size:28px"></i></div>
          <?php else: ?>
            <img id="imgPreview" class="img-upload-preview" src="" alt="" style="display:none">
            <div id="imgPreviewEmpty" class="img-upload-preview"><i class="bi bi-image" style="font-size:28px"></i></div>
          <?php endif; ?>
          <input type="file" class="form-control" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div class="form-group">
          <label for="codigo">Código / SKU</label>
          <input type="text" class="form-control" id="codigo" name="codigo" value="<?= htmlspecialchars($producto['codigo'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="nombreproducto">Nombre del producto</label>
          <input type="text" class="form-control" id="nombreproducto" name="nombreproducto" required
                 value="<?= htmlspecialchars($producto['nombreproducto']) ?>">
        </div>

        <div class="form-group">
          <label for="idcategoria">Categoría</label>
          <select class="form-control" id="idcategoria" name="idcategoria" required>
            <?php foreach ($categorias as $c): ?>
              <option value="<?= $c['idcategoria'] ?>" <?= $c['idcategoria'] == $producto['idcategoria'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombrecat']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="marca">Marca</label>
          <input type="text" class="form-control" id="marca" name="marca" value="<?= htmlspecialchars($producto['marca'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="idproveedor">Proveedor</label>
          <select class="form-control" id="idproveedor" name="idproveedor" required>
            <?php foreach ($proveedores as $p): ?>
              <option value="<?= $p['idproveedor'] ?>" <?= $p['idproveedor'] == $producto['idproveedor'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="precio_costo">Precio de costo (Bs)</label>
          <input type="number" class="form-control" id="precio_costo" name="precio_costo" step="0.01" min="0" data-type="nonneg" value="<?= $producto['precio_costo'] ?>">
        </div>

        <div class="form-group">
          <label for="precio">Precio de venta (Bs)</label>
          <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0.01" required data-type="positive" value="<?= $producto['precio'] ?>">
        </div>
        <div class="form-group">
          <label>Stock actual</label>
          <input type="number" class="form-control" value="<?= $producto['stock'] ?>" disabled>
          <div class="mt-1" style="font-size:11.5px"><a href="<?= BASE_URL ?>/inventario" style="color:var(--primary)">Usa el módulo de Inventario para ajustar el stock →</a></div>
        </div>

        <div class="form-group">
          <label for="stock_minimo">Stock mínimo (umbral de "stock crítico")</label>
          <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" min="0" data-type="nonneg" value="<?= $producto['stock_minimo'] ?>">
        </div>
        <div class="form-group full">
          <label for="descripcion">Descripción</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar cambios</button>
        <a href="<?= BASE_URL ?>/producto" class="btn btn-ghost">Cancelar</a>
      </div>
    </form>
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
  }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
