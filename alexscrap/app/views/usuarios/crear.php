<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="page-header"><div><div class="breadcrumb"><a href="<?= BASE_URL ?>/usuario">Usuarios</a> / Nuevo</div><h2>Nuevo Usuario</h2></div><a href="<?= BASE_URL ?>/usuario" class="btn btn-outline">← Volver</a></div>
<?php if(!empty($errores)): ?><div class="errores-list"><p>⚠️ Errores:</p><ul><?php foreach($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card"><div class="card-header"><h3>Datos del Nuevo Usuario</h3></div><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/usuario/guardar" data-validate novalidate>
<div class="form-grid">
  <div class="form-group full"><label>Nombre Completo <span class="required">*</span></label>
    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($dato['nombre']??'') ?>" required maxlength="100" placeholder="Nombre completo del usuario"></div>
  <div class="form-group"><label>Nombre de Usuario <span class="required">*</span></label>
    <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($dato['usuario']??'') ?>" required data-min="4" maxlength="50" placeholder="min. 4 caracteres" autocomplete="off">
    <span class="small text-muted">Solo letras, números y _ (sin puntos ni espacios)</span></div>
  <div class="form-group"><label>Rol <span class="required">*</span></label>
    <select name="rol" class="form-control" required>
      <option value="">— Seleccione —</option>
      <option value="VENDEDOR" <?= ($dato['rol']??'')==='VENDEDOR'?'selected':'' ?>>Vendedor</option>
      <option value="EMPLEADO" <?= ($dato['rol']??'')==='EMPLEADO'?'selected':'' ?>>Empleado</option>
      <option value="ADMIN"    <?= ($dato['rol']??'')==='ADMIN'   ?'selected':'' ?>>Administrador</option>
    </select></div>
  <div class="form-group"><label>Contraseña <span class="required">*</span></label>
    <input type="password" name="contrasena" class="form-control" required placeholder="Mínimo 6 caracteres" data-min="6" autocomplete="new-password"></div>
  <div class="form-group"><label>Repetir Contraseña <span class="required">*</span></label>
    <input type="password" name="contrasena2" class="form-control" required placeholder="Repite la contraseña" autocomplete="new-password"></div>
</div>
<div class="flex gap-2 mt-3"><button type="submit" class="btn btn-primary btn-lg">💾 Crear Usuario</button><a href="<?= BASE_URL ?>/usuario" class="btn btn-outline btn-lg">Cancelar</a></div>
</form></div></div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
