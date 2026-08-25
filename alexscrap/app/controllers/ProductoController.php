<?php
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Categoria.php';
require_once __DIR__ . '/../models/Proveedor.php';
require_once __DIR__ . '/../models/Inventario.php';

class ProductoController {

    private function verificarAcceso(): void {
        if (!in_array($_SESSION['rol'] ?? '', ['ADMIN', 'EMPLEADO', 'VENDEDOR'])) {
            header('Location: ' . BASE_URL . '/dashboard'); exit;
        }
    }

    private function soloGestion(): void {
        if (!in_array($_SESSION['rol'] ?? '', ['ADMIN', 'EMPLEADO'])) {
            header('Location: ' . BASE_URL . '/producto'); exit;
        }
    }

    public function index(): void {
        $this->verificarAcceso();
        $productoModel = new Producto();
        $productos  = $productoModel->obtenerTodos();
        $categorias = (new Categoria())->obtenerTodas();
        $activeMenu = 'producto';
        $pageTitle  = 'Productos';
        require_once __DIR__ . '/../views/productos/index.php';
    }

    public function categoria(string $id): void {
        $this->verificarAcceso();
        $idInt = (int) $id;
        $categoriaModel = new Categoria();
        $categoriaActual = $categoriaModel->obtenerPorId($idInt);
        if (!$categoriaActual) { header('Location: ' . BASE_URL . '/producto'); exit; }

        $productos  = (new Producto())->obtenerPorCategoria($idInt);
        $categorias = $categoriaModel->obtenerTodas();
        $activeMenu = 'producto';
        $pageTitle  = 'Productos — ' . $categoriaActual['nombrecat'];
        require_once __DIR__ . '/../views/productos/categoria.php';
    }

    /** Galería visual — disponible para ADMIN, EMPLEADO y VENDEDOR (solo lectura) */
    public function galeria(): void {
        $this->verificarAcceso();
        $productos  = (new Producto())->obtenerTodosConEstado();
        $activeMenu = 'producto';
        $pageTitle  = 'Galería de Productos';
        require_once __DIR__ . '/../views/productos/galeria.php';
    }

    public function crear(): void {
        $this->soloGestion();
        $categorias  = (new Categoria())->obtenerActivas();
        $proveedores = (new Proveedor())->obtenerTodos();
        $activeMenu  = 'producto';
        $pageTitle   = 'Nuevo Producto';
        require_once __DIR__ . '/../views/productos/crear.php';
    }

    public function guardar(): void {
        $this->soloGestion();

        $errores = $this->validar($_POST);
        [$imagen, $errorImg] = $this->procesarImagen();
        if ($errorImg) $errores[] = $errorImg;

        if ($errores) {
            $_SESSION['flash_error'] = implode(' ', $errores);
            header('Location: ' . BASE_URL . '/producto/crear'); exit;
        }

        $model = new Producto();
        try {
            $idNuevo = $model->crear([
                'codigo'         => trim($_POST['codigo'] ?? ''),
                'nombreproducto' => trim($_POST['nombreproducto']),
                'marca'          => trim($_POST['marca'] ?? ''),
                'descripcion'    => trim($_POST['descripcion'] ?? ''),
                'imagen'         => $imagen,
                'precio_costo'   => (float) ($_POST['precio_costo'] ?? 0),
                'precio'         => (float) $_POST['precio'],
                'stock_minimo'   => (int) ($_POST['stock_minimo'] ?? 5),
                'idcategoria'    => (int) $_POST['idcategoria'],
                'idproveedor'    => (int) $_POST['idproveedor'],
            ]);
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->mensajeAmigable($e);
            header('Location: ' . BASE_URL . '/producto/crear'); exit;
        }

        // El producto siempre nace con stock 0 — si se indicó una cantidad
        // inicial, se aplica como una ENTRADA de inventario automática.
        $stockInicial = (int) ($_POST['stock'] ?? 0);
        if ($stockInicial > 0) {
            (new Inventario())->registrarEntrada(
                $idNuevo, $stockInicial, 'Alta de producto', $_SESSION['idusuario'] ?? null
            );
        }
        header('Location: ' . BASE_URL . '/producto'); exit;
    }

    public function editar(string $id): void {
        $this->soloGestion();
        $producto = (new Producto())->obtenerPorId((int) $id);
        if (!$producto) { header('Location: ' . BASE_URL . '/producto'); exit; }
        $categorias  = (new Categoria())->obtenerActivas();
        $proveedores = (new Proveedor())->obtenerTodos();
        $activeMenu  = 'producto';
        $pageTitle   = 'Editar Producto';
        require_once __DIR__ . '/../views/productos/editar.php';
    }

    public function actualizar(string $id): void {
        $this->soloGestion();
        $idInt = (int) $id;
        $actual = (new Producto())->obtenerPorId($idInt);
        if (!$actual) { header('Location: ' . BASE_URL . '/producto'); exit; }

        $errores = $this->validar($_POST, $idInt);
        [$imagenNueva, $errorImg] = $this->procesarImagen();
        if ($errorImg) $errores[] = $errorImg;

        if ($errores) {
            $_SESSION['flash_error'] = implode(' ', $errores);
            header('Location: ' . BASE_URL . '/producto/editar/' . $idInt); exit;
        }

        $imagen = $imagenNueva ?? $actual['imagen'];
        if ($imagenNueva && $actual['imagen']) {
            $this->borrarImagen($actual['imagen']);
        }

        $model = new Producto();
        try {
            $model->actualizar($idInt, [
                'codigo'         => trim($_POST['codigo'] ?? ''),
                'nombreproducto' => trim($_POST['nombreproducto']),
                'marca'          => trim($_POST['marca'] ?? ''),
                'descripcion'    => trim($_POST['descripcion'] ?? ''),
                'imagen'         => $imagen,
                'precio_costo'   => (float) ($_POST['precio_costo'] ?? 0),
                'precio'         => (float) $_POST['precio'],
                'stock_minimo'   => (int) ($_POST['stock_minimo'] ?? 5),
                'idcategoria'    => (int) $_POST['idcategoria'],
                'idproveedor'    => (int) $_POST['idproveedor'],
            ]);
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->mensajeAmigable($e);
            header('Location: ' . BASE_URL . '/producto/editar/' . $idInt); exit;
        }
        header('Location: ' . BASE_URL . '/producto'); exit;
    }

    public function eliminar(string $id): void {
        $this->soloGestion();
        $model = new Producto();
        $idInt = (int) $id;
        $producto = $model->obtenerPorId($idInt);
        $model->eliminar($idInt);
        if ($producto && $producto['imagen']) $this->borrarImagen($producto['imagen']);
        header('Location: ' . BASE_URL . '/producto'); exit;
    }

    /* ---------------- Helpers ---------------- */

    private function validar(array $d, ?int $idActual = null): array {
        $errores = [];
        if (trim($d['nombreproducto'] ?? '') === '') $errores[] = 'El nombre del producto es obligatorio.';
        if (!isset($d['precio']) || (float) $d['precio'] <= 0) $errores[] = 'El precio de venta debe ser mayor a 0.';
        if (empty($d['idcategoria'])) $errores[] = 'Selecciona una categoría.';
        elseif (!(new Categoria())->obtenerPorId((int) $d['idcategoria'])) $errores[] = 'La categoría seleccionada no existe.';
        if (empty($d['idproveedor'])) $errores[] = 'Selecciona un proveedor.';

        $codigo = trim($d['codigo'] ?? '');
        if ($codigo !== '' && (new Producto())->existePorCodigo($codigo, $idActual)) {
            $errores[] = "Este producto ya está registrado (el código \"$codigo\" ya existe).";
        }
        return $errores;
    }

    /** Traduce una violación de restricción de la BD a un mensaje entendible */
    private function mensajeAmigable(PDOException $e): string {
        if ($e->getCode() === '23000') {
            if (str_contains($e->getMessage(), 'uq_prod_codigo')) return 'Este producto ya está registrado (código duplicado).';
            if (str_contains($e->getMessage(), 'fk_prod_cat'))    return 'La categoría seleccionada no es válida.';
            if (str_contains($e->getMessage(), 'fk_prod_prov'))   return 'El proveedor seleccionado no es válido.';
            return 'No se pudo guardar: el dato ingresado entra en conflicto con otro registro existente.';
        }
        return 'No se pudo guardar el producto. Intenta de nuevo.';
    }

    /**
     * Sube la imagen del producto si viene en $_FILES['imagen'].
     * @return array{0: ?string, 1: ?string} [nombre_de_archivo_guardado, mensaje_de_error]
     */
    private function procesarImagen(): array {
        if (empty($_FILES['imagen']['name']) || $_FILES['imagen']['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Ocurrió un error al subir la imagen.'];
        }
        if ($_FILES['imagen']['size'] > UPLOAD_MAX_SIZE) {
            return [null, 'La imagen no puede pesar más de 3 MB.'];
        }
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, UPLOAD_ALLOWED, true)) {
            return [null, 'Formato de imagen no permitido (usa JPG, PNG o WEBP).'];
        }

        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);

        $nombre  = 'prod_' . uniqid() . '.' . $ext;
        $destino = UPLOAD_PATH . $nombre;

        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            return [null, 'No se pudo guardar la imagen en el servidor.'];
        }
        return [$nombre, null];
    }

    private function borrarImagen(string $nombreArchivo): void {
        $ruta = UPLOAD_PATH . basename($nombreArchivo);
        if (is_file($ruta)) @unlink($ruta);
    }
}
