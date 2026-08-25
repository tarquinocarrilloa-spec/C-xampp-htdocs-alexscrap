<?php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Categoria.php';
require_once __DIR__ . '/../models/Cliente.php';

class DashboardController {

    private function auth(): void {
        if (!isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/auth/login'); exit;
        }
    }

    public function index(): void {
        $this->auth();

        $venta    = new Venta();
        $producto = new Producto();
        $cat      = new Categoria();

        $rol       = $_SESSION['rol']      ?? 'VENDEDOR';
        $idusuario = (int)($_SESSION['idusuario'] ?? 0);

        // Stock crítico se muestra para TODOS los roles (umbral propio de cada producto)
        $stockBajos     = $producto->conStockBajo();
        $stockCero      = $producto->conStockCero();    // stock = 0
        $totalProductos  = $producto->contar();
        $totalCategorias = $cat->contar();

        if ($rol === 'VENDEDOR') {
            $ventasHoy    = $venta->sumaHoyPorUsuario($idusuario);
            $numVentasHoy = 0;
            $ventasMes    = $venta->sumaMesPorUsuario($idusuario);
            $numVentasMes = 0;
            $ultimasVentas    = $venta->ultimasPorUsuario($idusuario, 5);
            $topProductos     = [];
        } else {
            $ventasHoy    = $venta->sumaHoy();
            $numVentasHoy = $venta->contarHoy();
            $ventasMes    = $venta->sumaMes();
            $numVentasMes = $venta->contarMes();
            $ultimasVentas    = $venta->ultimas(5);
            $topProductos     = $venta->topProductos(5);
        }

        // Últimos 8 productos para la tabla del dashboard
        $productosRecientes = array_slice($producto->obtenerTodos(), 0, 8);

        $pageTitle  = 'Dashboard';
        $activeMenu = 'dashboard';
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
