<?php
require_once __DIR__ . '/../models/Cliente.php';

class ClienteController {

    private function auth(): void {
        if (!isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/auth/login'); exit;
        }
    }

    public function index(): void {
        $this->auth();
        $model    = new Cliente();
        $clientes = $model->obtenerTodos();
        $ok  = $_GET['ok']  ?? null;
        $del = $_GET['del'] ?? null;
        $pageTitle  = 'Clientes';
        $activeMenu = 'cliente';
        require_once __DIR__ . '/../views/clientes/index.php';
    }

    public function crear(): void {
        $this->auth();
        $errores = []; $dato = [];
        $pageTitle  = 'Nuevo Cliente';
        $activeMenu = 'cliente';
        require_once __DIR__ . '/../views/clientes/crear.php';
    }

    public function guardarRapido(): void {
        $this->auth();
        header('Content-Type: application/json');
        $nombre   = trim($_POST['nombre']   ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '' || $apellido === '') {
            echo json_encode(['ok' => false, 'error' => 'Nombre y apellido son obligatorios.']);
            return;
        }
        $model = new Cliente();
        $id = $model->crear([
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'telefono' => $telefono,
            'email'    => '',
            'direccion'=> '',
        ]);
        echo json_encode(['ok' => true, 'id' => $id]);
    }

    public function guardar(): void {
        $this->auth();
        $dato    = $_POST;
        $errores = [];
        if (trim($dato['nombre'] ?? '') === '')   $errores[] = 'El nombre es obligatorio.';
        if (trim($dato['apellido'] ?? '') === '') $errores[] = 'El apellido es obligatorio.';

        if (!empty($errores)) {
            $pageTitle  = 'Nuevo Cliente'; $activeMenu = 'cliente';
            require_once __DIR__ . '/../views/clientes/crear.php'; return;
        }
        $model = new Cliente();
        $model->crear($dato);
        header('Location: ' . BASE_URL . '/cliente?ok=creado'); exit;
    }

    public function editar(string $id): void {
        $this->auth();
        $model   = new Cliente();
        $cliente = $model->obtenerPorId((int)$id);
        if (!$cliente) { header('Location: ' . BASE_URL . '/cliente'); exit; }
        $errores    = [];
        $pageTitle  = 'Editar Cliente';
        $activeMenu = 'cliente';
        require_once __DIR__ . '/../views/clientes/editar.php';
    }

    public function actualizar(): void {
        $this->auth();
        $dato    = $_POST;
        $errores = [];
        if (trim($dato['nombre'] ?? '') === '')   $errores[] = 'El nombre es obligatorio.';
        if (trim($dato['apellido'] ?? '') === '') $errores[] = 'El apellido es obligatorio.';

        if (!empty($errores)) {
            $model   = new Cliente();
            $cliente = $model->obtenerPorId((int)$dato['idcliente']);
            $pageTitle  = 'Editar Cliente'; $activeMenu = 'cliente';
            require_once __DIR__ . '/../views/clientes/editar.php'; return;
        }
        $model = new Cliente();
        $model->actualizar($dato);
        header('Location: ' . BASE_URL . '/cliente?ok=actualizado'); exit;
    }

    public function eliminar(string $id): void {
        $this->auth();
        if ($_SESSION['rol'] !== 'ADMIN') { header('Location: ' . BASE_URL . '/cliente'); exit; }
        $model = new Cliente();
        $model->eliminar((int)$id);
        header('Location: ' . BASE_URL . '/cliente?del=1'); exit;
    }
}
