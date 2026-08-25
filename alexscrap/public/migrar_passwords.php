<?php
/**
 * SCRIPT DE MIGRACIÓN — Encriptar contraseñas en texto plano a bcrypt
 * ScrapArte Bolivia
 *
 * INSTRUCCIONES:
 *   1. Abre: localhost/alexscrap/public/migrar_passwords.php
 *   2. Ejecuta UNA SOLA VEZ
 *   3. Elimina este archivo después de usarlo
 */

// Acceso solo desde localhost
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
    die('<h2 style="color:red">Acceso denegado. Solo desde localhost.</h2>');
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance()->getConnection();

// Obtener todos los usuarios
$usuarios = $db->query("SELECT idusuario, usuario, contrasena FROM usuario")->fetchAll(PDO::FETCH_ASSOC);

$migrados  = 0;
$omitidos  = 0;
$resultados = [];

foreach ($usuarios as $u) {
    $pass = $u['contrasena'];

    // Si ya es bcrypt (empieza con $2y$), omitir
    if (str_starts_with($pass, '$2y$') || str_starts_with($pass, '$2b$') || str_starts_with($pass, '$2a$')) {
        $omitidos++;
        $resultados[] = ['usuario' => $u['usuario'], 'estado' => '✅ Ya encriptada', 'color' => 'green'];
        continue;
    }

    // Encriptar y actualizar
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $stmt = $db->prepare("UPDATE usuario SET contrasena = ? WHERE idusuario = ?");
    $stmt->execute([$hash, $u['idusuario']]);
    $migrados++;
    $resultados[] = ['usuario' => $u['usuario'], 'estado' => '🔒 Encriptada ahora', 'color' => '#f97316'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Migración de contraseñas — ScrapArte</title>
  <style>
    body { font-family: sans-serif; background: #0a0a0a; color: #f0f0f0; padding: 40px; }
    h2 { color: #f97316; }
    table { border-collapse: collapse; width: 100%; max-width: 500px; margin-top: 20px; }
    th, td { padding: 10px 16px; border: 1px solid #333; text-align: left; }
    th { background: #1a1a1a; }
    .resumen { margin-top: 24px; padding: 16px; background: #141414;
               border: 1px solid #f97316; border-radius: 8px; max-width: 500px; }
    .aviso { margin-top: 20px; padding: 12px 16px; background: rgba(239,68,68,0.15);
             border: 1px solid #ef4444; border-radius: 8px; max-width: 500px; font-size: 14px; }
  </style>
</head>
<body>
  <h2>🔐 Migración de contraseñas — ScrapArte Bolivia</h2>

  <table>
    <thead><tr><th>Usuario</th><th>Estado</th></tr></thead>
    <tbody>
      <?php foreach ($resultados as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['usuario']) ?></td>
          <td style="color:<?= $r['color'] ?>"><?= $r['estado'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="resumen">
    <strong>Resumen:</strong><br>
    🔒 Encriptadas ahora: <strong><?= $migrados ?></strong><br>
    ✅ Ya estaban encriptadas: <strong><?= $omitidos ?></strong>
  </div>

  <div class="aviso">
    ⚠️ <strong>¡IMPORTANTE!</strong> Elimina este archivo después de usarlo:<br>
    <code>alexscrap/public/migrar_passwords.php</code>
  </div>
</body>
</html>
