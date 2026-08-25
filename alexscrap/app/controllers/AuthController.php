<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {

    public function login(): void {
        if (isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
        $error = null;
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function autenticar(): void {
        $usuario    = trim($_POST['usuario'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        if ($usuario === '' || $contrasena === '') {
            $error = 'Completa todos los campos.';
            require_once __DIR__ . '/../views/auth/login.php';
            return;
        }

        $model = new Usuario();
        $user  = $model->obtenerPorUsuario($usuario);

        if ($user && password_verify($contrasena, $user['contrasena'])) {
            $_SESSION['usuario']    = $user['usuario'];
            $_SESSION['nombre']     = $user['nombre'];
            $_SESSION['rol']        = $user['rol'];
            $_SESSION['idusuario']  = $user['idusuario'];
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }

        $error = 'Usuario o contraseña incorrectos.';
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void {
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login'); exit;
    }
}
