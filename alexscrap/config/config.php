<?php
// URL base del sistema (sin barra final)
// Carpeta instalada en XAMPP: alexscrap
define('BASE_URL', '/alexscrap/public');

// Nombre de la app
define('APP_NAME', 'ScrapArte');
define('APP_VERSION', '4.0');

// Carpeta física donde se guardan las fotos de producto subidas
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/productos/');
// Tamaño máximo permitido por imagen (bytes) — 3 MB
define('UPLOAD_MAX_SIZE', 3 * 1024 * 1024);
define('UPLOAD_ALLOWED', ['jpg', 'jpeg', 'png', 'webp']);

// A partir de esta cantidad, una línea de venta se considera "por mayor"
define('VENTA_MAYOR_UMBRAL', 10);
