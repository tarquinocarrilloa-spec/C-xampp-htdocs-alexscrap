<?php
/**
 * ScrapArte - Setup inicial
 * Crea el usuario administrador con contraseña bcrypt.
 * ELIMINAR este archivo después de usarlo.
 */
define('BASE_URL', '/alexscrap/public');
require_once __DIR__ . '/../config/database.php';

$mensaje = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $pass    = $_POST['pass']  ?? '';
    $pass2   = $_POST['pass2'] ?? '';

    if ($usuario === '') {
        $error = 'El usuario es obligatorio.';
    } elseif (strlen($pass) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($pass !== $pass2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        try {
            $db   = new Database();
            $conn = $db->conectar();

            $stmt = $conn->prepare("SELECT COUNT(*) FROM usuario WHERE usuario = ?");
            $stmt->execute([$usuario]);
            $existe = $stmt->fetchColumn();

            $hash = password_hash($pass, PASSWORD_BCRYPT);

            if ($existe) {
                $stmt = $conn->prepare("UPDATE usuario SET contrasena = ?, rol = 'ADMIN', activo = 1 WHERE usuario = ?");
                $stmt->execute([$hash, $usuario]);
                $mensaje = '✅ Contraseña actualizada para: <strong>' . htmlspecialchars($usuario) . '</strong>';
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO usuario (nombre, usuario, contrasena, rol) VALUES (?, ?, ?, 'ADMIN')"
                );
                $stmt->execute([$usuario, $usuario, $hash]);
                $mensaje = '✅ Administrador creado: <strong>' . htmlspecialchars($usuario) . '</strong>';
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>ScrapArte – Setup</title>
<style>
  body { font-family: sans-serif; background:#1a1209; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
  .box { background:#f5f0e8; border-radius:12px; padding:40px; max-width:420px; width:100%; }
  h2 { color:#1a1209; margin-bottom:8px; }
  p { color:#666; font-size:14px; margin-bottom:24px; }
  label { display:block; font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:1px; color:#7a6f61; margin-bottom:6px; margin-top:16px; }
  input { width:100%; padding:12px 14px; border:1.5px solid #d5cdc0; border-radius:8px; font-size:15px; box-sizing:border-box; }
  input:focus { outline:none; border-color:#f97316; box-shadow:0 0 0 3px rgba(249,115,22,0.15); }
  .pass-wrap { position:relative; }
  .pass-wrap input { padding-right:46px; }
  .eye-btn { position:absolute; right:0; top:0; height:100%; width:44px; background:none; border:none; cursor:pointer; font-size:18px; color:#7a6f61; }
  button[type=submit] { width:100%; padding:13px; background:#1a1209; color:#f5f0e8; border:none; border-radius:8px; font-size:15px; cursor:pointer; margin-top:20px; }
  .ok  { background:#e8f5e9; border:1px solid #a5d6a7; color:#2e7d32; padding:12px; border-radius:8px; margin-bottom:16px; }
  .err { background:#fef2f2; border:1px solid #fecaca; color:#c0392b; padding:12px; border-radius:8px; margin-bottom:16px; }
  .warn { background:#fff3cd; border:1px solid #ffc107; color:#856404; padding:12px; border-radius:8px; margin-top:16px; font-size:13px; }
</style>
</head>
<body>
<div class="box">
  <h2>✂️ ScrapArte — Setup</h2>
  <p>Crea o actualiza el usuario <strong>ADMIN</strong>.<br>
     Puedes usar correo con <strong>@</strong> como usuario.<br>
     <strong>Elimina este archivo después de usarlo.</strong></p>

  <?php if ($mensaje): ?>
    <div class="ok"><?= $mensaje ?><br><br><a href="<?= BASE_URL ?>/auth/login">→ Ir al login</a></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="err"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if (!$mensaje): ?>
  <form method="POST">
    <label>Usuario (o correo)</label>
    <input type="text" name="usuario" placeholder="admin o correo@ejemplo.com"
           value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>" autofocus required>

    <label>Contraseña</label>
    <div class="pass-wrap">
      <input type="password" id="p1" name="pass" placeholder="Mínimo 6 caracteres" required>
      <button type="button" class="eye-btn" onclick="toggle('p1',this)">👁</button>
    </div>

    <label>Repetir contraseña</label>
    <div class="pass-wrap">
      <input type="password" id="p2" name="pass2" placeholder="Repetir contraseña" required>
      <button type="button" class="eye-btn" onclick="toggle('p2',this)">👁</button>
    </div>

    <button type="submit">Crear / Actualizar administrador</button>
  </form>
  <?php endif; ?>

  <div class="warn">⚠️ Elimina <code>setup.php</code> de la carpeta <code>public/</code> una vez configurado.</div>
</div>
<script>
function toggle(id, btn) {
  const inp = document.getElementById(id);
  const showing = inp.type === 'text';
  inp.type = showing ? 'password' : 'text';
  btn.textContent = showing ? '👁' : '🙈';
}
</script>
</body>
</html>
