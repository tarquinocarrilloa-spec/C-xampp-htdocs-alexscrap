<?php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Producto.php';

class VentaController {

    private function auth(): void {
        if (!isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/auth/login'); exit;
        }
    }

    public function index(): void {
        $this->auth();
        $model      = new Venta();
        $rol        = $_SESSION['rol'] ?? 'VENDEDOR';
        $idusuario  = (int)($_SESSION['idusuario'] ?? 0);
        if ($rol === 'VENDEDOR') {
            $ventas      = $model->obtenerPorUsuario($idusuario);
            $ventasHoy   = $model->sumaHoyPorUsuario($idusuario);
            $ventasMes   = $model->sumaMesPorUsuario($idusuario);
            $ventasTotal = $model->sumaTotalPorUsuario($idusuario);
        } else {
            $ventas      = $model->obtenerTodas();
            $ventasHoy   = $model->sumaHoy();
            $ventasMes   = $model->sumaMes();
            $ventasTotal = $model->sumaTotal();
        }
        $pageTitle  = 'Tickets de Venta';
        $activeMenu = 'venta';
        require_once __DIR__ . '/../views/ventas/index.php';
    }

    public function nueva(): void {
        $this->auth();
        $clienteModel  = new Cliente();
        $productoModel = new Producto();
        $clientes      = $clienteModel->obtenerTodos();
        $productos     = $productoModel->obtenerTodos();
        $error         = null;

        // Si viene desde la Galería con "Vender este producto", precargarlo
        $productoPreseleccionado = null;
        if (!empty($_GET['producto'])) {
            $productoPreseleccionado = $productoModel->obtenerPorId((int) $_GET['producto']);
        }

        $pageTitle     = 'Nueva Venta';
        $activeMenu    = 'venta';
        require_once __DIR__ . '/../views/ventas/nueva.php';
    }

    public function guardar(): void {
        $this->auth();

        $idcliente   = (int)($_POST['idcliente'] ?? 0);
        $observacion = trim($_POST['observacion'] ?? '');
        $productos   = $_POST['productos']   ?? [];
        $cantidades  = $_POST['cantidades']  ?? [];
        $precios     = $_POST['precios']     ?? [];

        $errores = [];
        if (!$idcliente)          $errores[] = 'Selecciona un cliente.';
        if (empty($productos))    $errores[] = 'Agrega al menos un producto a la venta.';

        if (!empty($errores)) {
            $clienteModel  = new Cliente();
            $productoModel = new Producto();
            $clientes      = $clienteModel->obtenerTodos();
            $todos_prod    = $productoModel->obtenerTodos();
            $error = implode(' ', $errores);
            $pageTitle  = 'Nuevo Ticket de Venta';
            $activeMenu = 'venta';
            require_once __DIR__ . '/../views/ventas/nueva.php';
            return;
        }

        // Construir items
        $items = [];
        $total = 0.0;
        foreach ($productos as $i => $idprod) {
            $cantidad = (int)($cantidades[$i] ?? 1);
            $precio   = (float)($precios[$i] ?? 0);
            if ($idprod && $cantidad > 0 && $precio > 0) {
                $items[] = [
                    'idproducto'    => (int)$idprod,
                    'cantidad'      => $cantidad,
                    'preciounitario'=> $precio,
                ];
                $total += $cantidad * $precio;
            }
        }

        if (empty($items)) {
            $clienteModel  = new Cliente();
            $productoModel = new Producto();
            $clientes      = $clienteModel->obtenerTodos();
            $todos_prod    = $productoModel->obtenerTodos();
            $error = 'No se encontraron productos válidos en la venta.';
            $pageTitle  = 'Nuevo Ticket de Venta';
            $activeMenu = 'venta';
            require_once __DIR__ . '/../views/ventas/nueva.php';
            return;
        }

        try {
            $model   = new Venta();
            $idventa = $model->crear([
                'idcliente'   => $idcliente,
                'idusuario'   => $_SESSION['idusuario'],
                'total'       => $total,
                'observacion' => $observacion,
            ], $items);

            header('Location: ' . BASE_URL . '/venta/detalle/' . $idventa); exit;
        } catch (Exception $e) {
            $clienteModel  = new Cliente();
            $productoModel = new Producto();
            $clientes      = $clienteModel->obtenerTodos();
            $todos_prod    = $productoModel->obtenerTodos();
            $error = 'Error al guardar la venta: ' . $e->getMessage();
            $pageTitle  = 'Nuevo Ticket de Venta';
            $activeMenu = 'venta';
            require_once __DIR__ . '/../views/ventas/nueva.php';
        }
    }

    public function detalle(string $id): void {
        $this->auth();
        $model   = new Venta();
        $venta   = $model->obtenerPorId((int)$id);
        if (!$venta) { header('Location: ' . BASE_URL . '/venta'); exit; }
        $detalle = $model->detalle((int)$id);
        $pageTitle  = 'Ticket de Venta #' . $id;
        $activeMenu = 'venta';
        require_once __DIR__ . '/../views/ventas/detalle.php';
    }
}
