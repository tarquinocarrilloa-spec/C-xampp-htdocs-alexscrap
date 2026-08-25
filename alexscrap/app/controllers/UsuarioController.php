<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {

    private function auth(): void {
        if (!isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/auth/login'); exit;
        }
        if ($_SESSION['rol'] !== 'ADMIN') {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
    }

    public function index(): void {
        $this->auth();
        $model    = new Usuario();
        $usuarios = $model->obtenerTodos();
        $ok  = $_GET['ok']  ?? null;
        $del = $_GET['del'] ?? null;
        $pageTitle  = 'Usuarios';
        $activeMenu = 'usuario';
        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    public function crear(): void {
        $this->auth();
        $errores = []; $dato = [];
        $pageTitle  = 'Nuevo Usuario';
        $activeMenu = 'usuario';
        require_once __DIR__ . '/../views/usuarios/crear.php';
    }

    public function guardar(): void {
        $this->auth();
        $dato    = $_POST;
        $errores = [];
        $model   = new Usuario();

        if (trim($dato['nombre'] ?? '') === '')         $errores[] = 'El nombre es obligatorio.';
        if (strlen(trim($dato['usuario'] ?? '')) < 4)   $errores[] = 'El usuario debe tener mínimo 4 caracteres.';
        if (strlen($dato['contrasena'] ?? '') < 6)      $errores[] = 'La contraseña debe tener mínimo 6 caracteres.';
        if (($dato['contrasena'] ?? '') !== ($dato['contrasena2'] ?? ''))
                                                         $errores[] = 'Las contraseñas no coinciden.';
        if ($model->usuarioExiste(trim($dato['usuario'] ?? '')))
                                                         $errores[] = 'El nombre de usuario ya existe.';

        if (!empty($errores)) {
            $pageTitle  = 'Nuevo Usuario'; $activeMenu = 'usuario';
            require_once __DIR__ . '/../views/usuarios/crear.php'; return;
        }
        $model->crear($dato);
        header('Location: ' . BASE_URL . '/usuario?ok=creado'); exit;
    }

    public function editar(string $id): void {
        $this->auth();
        $model   = new Usuario();
        $usuario = $model->obtenerPorId((int)$id);
        if (!$usuario) { header('Location: ' . BASE_URL . '/usuario'); exit; }
        $errores    = [];
        $dato       = $usuario;
        $pageTitle  = 'Editar Usuario';
        $activeMenu = 'usuario';
        require_once __DIR__ . '/../views/usuarios/editar.php';
    }

    public function actualizar(): void {
        $this->auth();
        $dato    = $_POST;
        $errores = [];
        $model   = new Usuario();

        if (trim($dato['nombre'] ?? '') === '')       $errores[] = 'El nombre es obligatorio.';
        if (strlen(trim($dato['usuario'] ?? '')) < 4) $errores[] = 'El usuario debe tener mínimo 4 caracteres.';
        if (!empty($dato['contrasena']) && strlen($dato['contrasena']) < 6)
                                                       $errores[] = 'La contraseña debe tener mínimo 6 caracteres.';
        if (!empty($dato['contrasena']) && $dato['contrasena'] !== $dato['contrasena2'])
                                                       $errores[] = 'Las contraseñas no coinciden.';
        if ($model->usuarioExiste(trim($dato['usuario'] ?? ''), (int)$dato['idusuario']))
                                                       $errores[] = 'El nombre de usuario ya existe.';

        // No permitir deshabilitar al único admin
        if ((int)$dato['idusuario'] === (int)$_SESSION['idusuario']) {
            $dato['activo'] = 1;
            $dato['rol']    = 'ADMIN';
        }

        if (!empty($errores)) {
            $usuario    = $model->obtenerPorId((int)$dato['idusuario']);
            $pageTitle  = 'Editar Usuario'; $activeMenu = 'usuario';
            require_once __DIR__ . '/../views/usuarios/editar.php'; return;
        }
        $model->actualizar($dato);
        header('Location: ' . BASE_URL . '/usuario?ok=actualizado'); exit;
    }

    public function eliminar(string $id): void {
        $this->auth();
        $idBorrar = (int)$id;
        if ($idBorrar === (int)$_SESSION['idusuario']) {
            header('Location: ' . BASE_URL . '/usuario?err=self'); exit;
        }
        $model = new Usuario();
        $model->eliminar($idBorrar);
        header('Location: ' . BASE_URL . '/usuario?del=1'); exit;
    }
}
