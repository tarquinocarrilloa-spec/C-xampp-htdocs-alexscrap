<?php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Categoria.php';

class ReporteController {

    private function verificarAcceso(): void {
        if (($_SESSION['rol'] ?? '') !== 'ADMIN') {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
    }

    public function index(): void {
        $this->verificarAcceso();
        $venta     = new Venta();
        $producto  = new Producto();
        $categoria = new Categoria();

        $ventasHoy      = $venta->sumaHoy();
        $numVentasHoy   = $venta->contarHoy();
        $ventasMes      = $venta->sumaMes();
        $numVentasMes   = $venta->contarMes();
        $ventasTotal    = $venta->sumaTotal();
        $totalProductos = $producto->contar();
        $totalCategorias= $categoria->contar();
        $topProductos   = $venta->topProductos(5);

        $stockCero    = $producto->conStockCero();
        $stockBajos   = $producto->conStockBajo();
        $stockCritico = array_merge($stockCero, $stockBajos);

        $ultimasVentas = $venta->ultimas(8);

        $activeMenu = 'reporte';
        $pageTitle  = 'Reportes';
        require_once __DIR__ . '/../views/reporte/index.php';
    }

    /** Ranking de productos más / menos vendidos, con filtro de período */
    public function ranking(): void {
        $this->verificarAcceso();
        $periodo = $_GET['periodo'] ?? 'todo';
        if (!in_array($periodo, ['hoy', 'semana', 'mes', 'anio', 'todo'], true)) $periodo = 'todo';

        $ranking = (new Venta())->rankingProductos($periodo);

        $masVendido   = $ranking[0] ?? null;
        $menosVendido = count($ranking) > 1 ? end($ranking) : null;
        $totalVendido = array_sum(array_column($ranking, 'unidades'));
        $destacados50 = array_values(array_filter($ranking, fn($r) => (int) $r['unidades'] >= 50));

        $activeMenu = 'ranking';
        $pageTitle  = 'Ranking de Productos';
        require_once __DIR__ . '/../views/reporte/ranking.php';
    }
}
