<?php
class AyudaController {

    private function auth(): void {
        if (!isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/auth/login'); exit;
        }
    }

    public function index(): void {
        $this->auth();
        $pageTitle  = 'Manual de Usuario';
        $activeMenu = 'ayuda';
        require_once __DIR__ . '/../views/ayuda/index.php';
    }
}
