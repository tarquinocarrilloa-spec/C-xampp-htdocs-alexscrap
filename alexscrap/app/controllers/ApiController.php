<?php
require_once __DIR__ . '/../models/Producto.php';

/**
 * Endpoints JSON livianos para los buscadores en vivo (dashboard,
 * stock crítico, inventario y el carrito de ventas). No requieren
 * vista — solo devuelven datos.
 */
class ApiController {

    private function verificarSesion(): void {
        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'No autenticado']);
            exit;
        }
    }

    /** Autocompletado para el carrito de Nueva Venta — shape simple */
    public function productos(): void {
        $this->verificarSesion();
        header('Content-Type: application/json');
        $q = trim($_GET['q'] ?? '');
        if ($q === '') { echo '[]'; return; }
        $resultados = (new Producto())->buscar($q);
        foreach ($resultados as &$r) {
            $r['imagen_url'] = $r['imagen'] ? BASE_URL . '/../assets/uploads/productos/' . $r['imagen'] : null;
        }
        echo json_encode($resultados);
    }

    /**
     * Buscador con estado de stock — usado por el Dashboard, la sección
     * de Stock Crítico y el buscador del módulo Inventario. Devuelve
     * imagen, código, categoría, subcategoría, precio, stock y estado
     * (ok / bajo / cero) para que cada pantalla lo pinte igual.
     */
    public function stock(): void {
        $this->verificarSesion();
        header('Content-Type: application/json');
        $q = trim($_GET['q'] ?? '');
        if ($q === '') { echo '[]'; return; }
        $resultados = (new Producto())->buscarConEstado($q, 12);
        foreach ($resultados as &$r) {
            $r['imagen_url'] = $r['imagen'] ? BASE_URL . '/../assets/uploads/productos/' . $r['imagen'] : null;
        }
        echo json_encode($resultados);
    }
}
