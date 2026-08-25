<?php
require_once __DIR__ . '/../models/Proveedor.php';

class ProveedorController {

    private function auth(): void {
        if (!isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/auth/login'); exit;
        }
        if (!in_array($_SESSION['rol'] ?? '', ['ADMIN', 'EMPLEADO'])) {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
    }
    private function adminOnly(): void {
        $this->auth();
        if ($_SESSION['rol'] !== 'ADMIN') {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
    }

    public function index(): void {
        $this->auth();
        $model       = new Proveedor();
        $proveedores = $model->obtenerTodos();
        $ok  = $_GET['ok']  ?? null;
        $del = $_GET['del'] ?? null;
        $err = $_GET['err'] ?? null;
        $pageTitle  = 'Proveedores';
        $activeMenu = 'proveedor';
        require_once __DIR__ . '/../views/proveedores/index.php';
    }

    public function crear(): void {
        $this->adminOnly();
        $errores = []; $dato = [];
        $pageTitle  = 'Nuevo Proveedor';
        $activeMenu = 'proveedor';
        require_once __DIR__ . '/../views/proveedores/crear.php';
    }

    public function guardar(): void {
        $this->adminOnly();
        $dato    = $_POST;
        $errores = [];
        if (trim($dato['nombre'] ?? '') === '') $errores[] = 'El nombre es obligatorio.';
        if (!empty($errores)) {
            $pageTitle  = 'Nuevo Proveedor'; $activeMenu = 'proveedor';
            require_once __DIR__ . '/../views/proveedores/crear.php'; return;
        }
        $model = new Proveedor();
        $model->crear($dato);
        header('Location: ' . BASE_URL . '/proveedor?ok=creado'); exit;
    }

    public function editar(string $id): void {
        $this->adminOnly();
        $model     = new Proveedor();
        $proveedor = $model->obtenerPorId((int)$id);
        if (!$proveedor) { header('Location: ' . BASE_URL . '/proveedor'); exit; }
        $errores    = [];
        $dato       = $proveedor;
        $pageTitle  = 'Editar Proveedor';
        $activeMenu = 'proveedor';
        require_once __DIR__ . '/../views/proveedores/editar.php';
    }

    public function actualizar(): void {
        $this->adminOnly();
        $dato    = $_POST;
        $errores = [];
        if (trim($dato['nombre'] ?? '') === '') $errores[] = 'El nombre es obligatorio.';
        if (!empty($errores)) {
            $model     = new Proveedor();
            $proveedor = $model->obtenerPorId((int)$dato['idproveedor']);
            $pageTitle  = 'Editar Proveedor'; $activeMenu = 'proveedor';
            require_once __DIR__ . '/../views/proveedores/editar.php'; return;
        }
        $model = new Proveedor();
        $model->actualizar($dato);
        header('Location: ' . BASE_URL . '/proveedor?ok=actualizado'); exit;
    }

    public function eliminar(string $id): void {
        $this->adminOnly();
        $model = new Proveedor();
        if ($model->tieneProductos((int)$id)) {
            header('Location: ' . BASE_URL . '/proveedor?err=tiene_productos'); exit;
        }
        $model->eliminar((int)$id);
        header('Location: ' . BASE_URL . '/proveedor?del=1'); exit;
    }
}
