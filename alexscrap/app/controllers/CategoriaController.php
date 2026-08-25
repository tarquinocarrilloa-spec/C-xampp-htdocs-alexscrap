<?php
require_once __DIR__ . '/../models/Categoria.php';

class CategoriaController {

    private function verificarAcceso(): void {
        if (!in_array($_SESSION['rol'] ?? '', ['ADMIN', 'EMPLEADO'])) {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
    }

    public function index(): void {
        $this->verificarAcceso();
        $q = trim($_GET['q'] ?? '');
        $model = new Categoria();
        $categorias = $q !== '' ? $model->buscar($q) : $model->obtenerTodas();
        $activeMenu = 'categoria';
        $pageTitle  = 'Categorías';
        require_once __DIR__ . '/../views/categorias/index.php';
    }

    public function crear(): void {
        $this->verificarAcceso();
        $activeMenu = 'categoria';
        $pageTitle  = 'Nueva Categoría';
        require_once __DIR__ . '/../views/categorias/crear.php';
    }

    public function guardar(): void {
        $this->verificarAcceso();
        $model = new Categoria();
        $nombre = trim($_POST['nombrecat'] ?? '');

        if ($nombre === '') {
            $_SESSION['flash_error'] = 'El nombre de la categoría es obligatorio.';
        } elseif ($model->existePorNombre($nombre)) {
            $_SESSION['flash_error'] = "Ya existe una categoría llamada «$nombre». No se creó una nueva.";
        } else {
            $model->crear(['nombrecat' => $nombre, 'descripcion' => trim($_POST['descripcion'] ?? '')]);
        }
        header('Location: ' . BASE_URL . '/categoria'); exit;
    }

    public function editar(string $id): void {
        $this->verificarAcceso();
        $model = new Categoria();
        $categoria = $model->obtenerPorId((int) $id);
        if (!$categoria) { header('Location: ' . BASE_URL . '/categoria'); exit; }
        $activeMenu = 'categoria';
        $pageTitle  = 'Editar Categoría';
        require_once __DIR__ . '/../views/categorias/editar.php';
    }

    public function actualizar(string $id): void {
        $this->verificarAcceso();
        $idInt  = (int) $id;
        $model  = new Categoria();
        $nombre = trim($_POST['nombrecat'] ?? '');

        if ($nombre === '') {
            $_SESSION['flash_error'] = 'El nombre de la categoría es obligatorio.';
        } elseif ($model->existePorNombre($nombre, $idInt)) {
            $_SESSION['flash_error'] = "Ya existe otra categoría llamada «$nombre».";
        } else {
            $model->actualizar($idInt, ['nombrecat' => $nombre, 'descripcion' => trim($_POST['descripcion'] ?? '')]);
        }
        header('Location: ' . BASE_URL . '/categoria'); exit;
    }

    /** Activar / desactivar sin borrar (para categorías que ya no se usan pero tienen historial) */
    public function alternar(string $id): void {
        $this->verificarAcceso();
        (new Categoria())->alternarActivo((int) $id);
        header('Location: ' . BASE_URL . '/categoria'); exit;
    }

    public function eliminar(string $id): void {
        $this->verificarAcceso();
        $model = new Categoria();
        $idInt = (int) $id;

        if ($model->tieneProductos($idInt)) {
            $_SESSION['flash_error'] = 'No se puede eliminar: hay productos asociados a esta categoría. Reasígnalos a otra categoría primero, o desactívala en vez de eliminarla.';
        } else {
            $model->eliminar($idInt);
        }
        header('Location: ' . BASE_URL . '/categoria'); exit;
    }
}
