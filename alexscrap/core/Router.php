<?php
class Router {

    private array $controllerMap = [
        ''             => ['file' => 'DashboardController',  'class' => 'DashboardController'],
        'dashboard'    => ['file' => 'DashboardController',  'class' => 'DashboardController'],
        'auth'         => ['file' => 'AuthController',       'class' => 'AuthController'],
        'producto'     => ['file' => 'ProductoController',   'class' => 'ProductoController'],
        'venta'        => ['file' => 'VentaController',      'class' => 'VentaController'],
        'inventario'   => ['file' => 'InventarioController', 'class' => 'InventarioController'],
        'cliente'      => ['file' => 'ClienteController',    'class' => 'ClienteController'],
        'usuario'      => ['file' => 'UsuarioController',    'class' => 'UsuarioController'],
        'categoria'    => ['file' => 'CategoriaController',  'class' => 'CategoriaController'],
        'proveedor'    => ['file' => 'ProveedorController',  'class' => 'ProveedorController'],
        'api'          => ['file' => 'ApiController',        'class' => 'ApiController'],
        'reporte'      => ['file' => 'ReporteController',    'class' => 'ReporteController'],
        'ayuda'        => ['file' => 'AyudaController',      'class' => 'AyudaController'],
    ];

    public function run(): void {
        $url      = $_GET['url'] ?? '';
        $url      = trim($url, '/');
        $segments = $url !== '' ? explode('/', $url) : [''];
        $method   = $_SERVER['REQUEST_METHOD'];

        $resource = strtolower($segments[0] ?? '');
        $action   = $segments[1] ?? 'index';
        $param    = $segments[2] ?? null;

        if (!isset($this->controllerMap[$resource])) {
            $this->notFound();
            return;
        }

        $map  = $this->controllerMap[$resource];
        $file = __DIR__ . '/../app/controllers/' . $map['file'] . '.php';

        if (!file_exists($file)) {
            $this->notFound();
            return;
        }

        require_once $file;
        $class      = $map['class'];
        $controller = new $class();

        if ($resource === 'auth' && $action === 'login' && $method === 'POST') {
            $action = 'autenticar';
        }

        if (!method_exists($controller, $action)) {
            $this->notFound();
            return;
        }

        $param !== null ? $controller->$action($param) : $controller->$action();
    }

    private function notFound(): void {
        http_response_code(404);
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
              <title>404 - ScrapArte</title>
              <style>body{font-family:sans-serif;background:#14201a;color:#f3efe2;display:flex;
              align-items:center;justify-content:center;min-height:100vh;margin:0;}
              .box{text-align:center;}h1{color:#ee6b68;font-size:80px;margin:0;}
              p{color:#c7d2b8;margin:12px 0;}
              a{color:#ee6b68;}</style></head><body>
              <div class="box"><h1>404</h1>
              <p>Página no encontrada</p>
              <a href="' . BASE_URL . '/dashboard">← Volver al inicio</a>
              </div></body></html>';
    }
}
