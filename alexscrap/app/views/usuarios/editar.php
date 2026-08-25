<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="page-header"><div><div class="breadcrumb"><a href="<?= BASE_URL ?>/usuario">Usuarios</a> / Editar</div><h2>Editar Usuario</h2></div><a href="<?= BASE_URL ?>/usuario" class="btn btn-outline">← Volver</a></div>
<?php if(!empty($errores)): ?><div class="errores-list"><p>⚠️ Errores:</p><ul><?php foreach($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card"><div class="card-header"><h3>Usuario #<?= $usuario['idusuario'] ?> — <?= htmlspecialchars($usuario['nombre']) ?></h3></div><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/usuario/actualizar" data-validate novalidate>
<input type="hidden" name="idusuario" value="<?= $usuario['idusuario'] ?>">
<div class="form-grid">
  <div class="form-group full"><label>Nombre Completo <span class="required">*</span></label>
    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required maxlength="100"></div>
  <div class="form-group"><label>Nombre de Usuario <span class="required">*</span></label>
    <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($usuario['usuario']) ?>" required data-min="4" maxlength="50">
    <span class="small text-muted">Solo letras, números y _</span></div>
  <div class="form-group"><label>Rol</label>
    <select name="rol" class="form-control" <?= $usuario['idusuario']==$_SESSION['idusuario']?'disabled':'' ?>>
      <option value="VENDEDOR" <?= $usuario['rol']==='VENDEDOR'?'selected':'' ?>>Vendedor</option>
      <option value="EMPLEADO" <?= $usuario['rol']==='EMPLEADO'?'selected':'' ?>>Empleado</option>
      <option value="ADMIN"    <?= $usuario['rol']==='ADMIN'   ?'selected':'' ?>>Administrador</option>
    </select>
    <?php if($usuario['idusuario']==$_SESSION['idusuario']): ?><input type="hidden" name="rol" value="ADMIN"><?php endif; ?></div>
  <div class="form-group"><label>Estado</label>
    <select name="activo" class="form-control" <?= $usuario['idusuario']==$_SESSION['idusuario']?'disabled':'' ?>>
      <option value="1" <?= $usuario['activo']?'selected':'' ?>>Activo</option>
      <option value="0" <?= !$usuario['activo']?'selected':'' ?>>Inactivo</option>
    </select>
    <?php if($usuario['idusuario']==$_SESSION['idusuario']): ?><input type="hidden" name="activo" value="1"><?php endif; ?></div>
  <div class="form-group"><label>Nueva Contraseña <span class="text-muted small">(vacío = no cambiar)</span></label>
    <input type="password" name="contrasena" class="form-control" placeholder="Mínimo 6 caracteres" autocomplete="new-password"></div>
  <div class="form-group"><label>Repetir Contraseña</label>
    <input type="password" name="contrasena2" class="form-control" autocomplete="new-password"></div>
</div>
<div class="flex gap-2 mt-3"><button type="submit" class="btn btn-primary btn-lg">💾 Actualizar</button><a href="<?= BASE_URL ?>/usuario" class="btn btn-outline btn-lg">Cancelar</a></div>
</form></div></div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
