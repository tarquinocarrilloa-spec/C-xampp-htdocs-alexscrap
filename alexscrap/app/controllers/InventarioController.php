<?php
require_once __DIR__ . '/../models/Inventario.php';
require_once __DIR__ . '/../models/Producto.php';

class InventarioController {

    private function verificarAcceso(): void {
        if (!in_array($_SESSION['rol'] ?? '', ['ADMIN', 'EMPLEADO'])) {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
    }

    public function index(): void {
        $this->verificarAcceso();
        $movimientos = (new Inventario())->obtenerTodos();
        $productos   = (new Producto())->obtenerTodosConEstado();
        $activeMenu  = 'inventario';
        $pageTitle   = 'Inventario';
        require_once __DIR__ . '/../views/inventario/index.php';
    }

    /** Registrar un movimiento de stock: entrada, salida o ajuste manual */
    public function movimiento(): void {
        $this->verificarAcceso();
        $idproducto = (int) ($_POST['idproducto'] ?? 0);
        $tipo       = $_POST['tipo'] ?? 'ENTRADA';
        $cantidad   = (int) ($_POST['cantidad'] ?? 0);
        $referencia = trim($_POST['referencia'] ?? '') ?: null;

        $model = new Inventario();
        $idusuario = $_SESSION['idusuario'] ?? null;
        try {
            if ($idproducto <= 0) throw new Exception('Selecciona un producto.');

            if ($tipo === 'AJUSTE') {
                if ($cantidad < 0) throw new Exception('El stock no puede ser negativo.');
                $model->registrarAjuste($idproducto, $cantidad, $referencia ?: 'Ajuste manual (conteo físico)', $idusuario);
            } elseif ($tipo === 'SALIDA') {
                if ($cantidad <= 0) throw new Exception('La cantidad debe ser mayor a 0.');
                $model->registrarSalida($idproducto, $cantidad, $referencia ?: 'Salida manual', $idusuario);
            } else {
                if ($cantidad <= 0) throw new Exception('La cantidad debe ser mayor a 0.');
                $model->registrarEntrada($idproducto, $cantidad, $referencia ?: 'Entrada manual', $idusuario);
            }
            $_SESSION['flash_ok'] = 'Movimiento de stock registrado correctamente.';
        } catch (Exception $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }
        header('Location: ' . BASE_URL . '/inventario'); exit;
    }

    /** Alias retrocompatible — el formulario original solo tenía "entrada" */
    public function entrada(): void {
        $_POST['tipo'] = 'ENTRADA';
        $this->movimiento();
    }
}
