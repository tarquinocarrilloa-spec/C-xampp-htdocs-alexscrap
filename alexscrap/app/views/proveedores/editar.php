<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="page-header"><div><div class="breadcrumb"><a href="<?= BASE_URL ?>/proveedor">Proveedores</a> / Editar</div><h2>Editar Proveedor</h2></div><a href="<?= BASE_URL ?>/proveedor" class="btn btn-outline">← Volver</a></div>
<?php if(!empty($errores)): ?><div class="errores-list"><p>⚠️ Errores:</p><ul><?php foreach($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card" style="max-width:700px"><div class="card-header"><h3>Proveedor #<?= $proveedor['idproveedor'] ?></h3></div><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/proveedor/actualizar" data-validate novalidate>
<input type="hidden" name="idproveedor" value="<?= $proveedor['idproveedor'] ?>">
<div class="form-grid">
  <div class="form-group full"><label>Nombre <span class="required">*</span></label><input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($proveedor['nombre']) ?>" required maxlength="100"></div>
  <div class="form-group"><label>Teléfono</label><input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($proveedor['telefono']??'') ?>" maxlength="20"></div>
  <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($proveedor['email']??'') ?>"></div>
  <div class="form-group full"><label>Dirección</label><input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($proveedor['direccion']??'') ?>" maxlength="255"></div>
</div>
<div class="flex gap-2 mt-3"><button type="submit" class="btn btn-primary btn-lg">💾 Actualizar</button><a href="<?= BASE_URL ?>/proveedor" class="btn btn-outline btn-lg">Cancelar</a></div>
</form></div></div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
