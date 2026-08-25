<?php
require_once __DIR__ . '/BaseModel.php';

class Producto extends BaseModel {

    public function obtenerTodos(): array {
        return $this->db->query(
            "SELECT p.*, c.nombrecat, pr.nombre AS proveedor_nombre
             FROM producto p
             LEFT JOIN categoria c  ON p.idcategoria = c.idcategoria
             LEFT JOIN proveedor pr ON p.idproveedor  = pr.idproveedor
             ORDER BY p.nombreproducto"
        )->fetchAll();
    }

    public function obtenerPorId(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nombrecat, pr.nombre AS proveedor_nombre
             FROM producto p
             LEFT JOIN categoria c  ON p.idcategoria = c.idcategoria
             LEFT JOIN proveedor pr ON p.idproveedor  = pr.idproveedor
             WHERE p.idproducto = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function obtenerPorCodigo(string $codigo): array|false {
        $stmt = $this->db->prepare("SELECT * FROM producto WHERE codigo = ?");
        $stmt->execute([$codigo]);
        return $stmt->fetch();
    }

    /** true si YA existe un producto con ese código (para bloquear duplicados) */
    public function existePorCodigo(string $codigo, ?int $excluirId = null): bool {
        if (trim($codigo) === '') return false;
        $sql = "SELECT COUNT(*) FROM producto WHERE codigo = ?";
        $params = [$codigo];
        if ($excluirId !== null) { $sql .= " AND idproducto != ?"; $params[] = $excluirId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function obtenerPorCategoria(int $idcategoria): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nombrecat
             FROM producto p
             LEFT JOIN categoria c ON p.idcategoria = c.idcategoria
             WHERE p.idcategoria = ?
             ORDER BY p.nombreproducto"
        );
        $stmt->execute([$idcategoria]);
        return $stmt->fetchAll();
    }

    public function buscar(string $q): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nombrecat
             FROM producto p
             LEFT JOIN categoria c ON p.idcategoria = c.idcategoria
             WHERE p.nombreproducto LIKE ? OR p.marca LIKE ? OR p.codigo LIKE ?
             ORDER BY p.nombreproducto LIMIT 15"
        );
        $like = "%$q%";
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }

    /**
     * Búsqueda con estado de stock ya calculado — usada por los buscadores
     * en vivo (dashboard, stock crítico, inventario y el carrito de
     * Nueva Venta). Busca por nombre, marca, código o categoría.
     *
     * Orden pensado para vender: primero lo que empieza igual al término
     * buscado, después lo que lo contiene en el nombre, después
     * coincidencias por marca o código — y dentro de cada grupo, lo que
     * SÍ tiene stock antes que lo agotado (para no ofrecer al cliente
     * algo que no se puede vender).
     */
    public function buscarConEstado(string $q, int $limit = 12): array {
        $stmt = $this->db->prepare(
            "SELECT p.idproducto, p.codigo, p.nombreproducto, p.marca, p.imagen,
                    p.precio, p.stock, p.stock_minimo, c.nombrecat,
                    CASE
                        WHEN p.stock = 0 THEN 'cero'
                        WHEN p.stock <= p.stock_minimo THEN 'bajo'
                        ELSE 'ok'
                    END AS estado
             FROM producto p
             LEFT JOIN categoria c ON p.idcategoria = c.idcategoria
             WHERE p.nombreproducto LIKE ? OR p.marca LIKE ? OR p.codigo LIKE ? OR c.nombrecat LIKE ?
             ORDER BY
                CASE
                    WHEN p.nombreproducto LIKE ? THEN 0
                    WHEN p.nombreproducto LIKE ? THEN 1
                    WHEN p.marca LIKE ?          THEN 2
                    WHEN p.codigo LIKE ?         THEN 3
                    ELSE 4
                END,
                (p.stock = 0) ASC,
                p.nombreproducto ASC
             LIMIT ?"
        );
        $like = "%$q%"; $prefijo = "$q%";
        $stmt->execute([$like, $like, $like, $like, $prefijo, $like, $like, $like, $limit]);
        return $stmt->fetchAll();
    }

    /** Todo el catálogo con estado — para las tablas de Inventario / Galería */
    public function obtenerTodosConEstado(): array {
        return $this->db->query(
            "SELECT p.*, c.nombrecat,
                    CASE
                        WHEN p.stock = 0 THEN 'cero'
                        WHEN p.stock <= p.stock_minimo THEN 'bajo'
                        ELSE 'ok'
                    END AS estado
             FROM producto p
             LEFT JOIN categoria c ON p.idcategoria = c.idcategoria
             ORDER BY p.nombreproducto"
        )->fetchAll();
    }

    /** Productos con stock bajo (pero no cero), según el mínimo propio de cada producto */
    public function conStockBajo(): array {
        return $this->db->query(
            "SELECT p.*, c.nombrecat
             FROM producto p
             LEFT JOIN categoria c ON p.idcategoria = c.idcategoria
             WHERE p.stock > 0 AND p.stock <= p.stock_minimo
             ORDER BY p.stock ASC"
        )->fetchAll();
    }

    public function conStockCero(): array {
        return $this->db->query(
            "SELECT p.*, c.nombrecat
             FROM producto p
             LEFT JOIN categoria c ON p.idcategoria = c.idcategoria
             WHERE p.stock = 0
             ORDER BY p.nombreproducto"
        )->fetchAll();
    }

    /**
     * Crea el producto SIEMPRE con stock = 0. El stock inicial (si el
     * usuario indicó uno) se aplica aparte con Inventario::registrarEntrada()
     * desde el controlador, para que quede su propio movimiento de
     * ENTRADA automático.
     */
    public function crear(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO producto
                (codigo, nombreproducto, marca, descripcion, imagen, precio_costo, precio,
                 stock, stock_minimo, idcategoria, idproveedor)
             VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?)"
        );
        $stmt->execute([
            $d['codigo'] ?: null,
            $d['nombreproducto'],
            $d['marca'] ?: null,
            $d['descripcion'] ?: null,
            $d['imagen'] ?? null,
            $d['precio_costo'] ?? 0,
            $d['precio'],
            $d['stock_minimo'] ?? 5,
            $d['idcategoria'],
            $d['idproveedor'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): bool {
        $stmt = $this->db->prepare(
            "UPDATE producto SET
                codigo = ?, nombreproducto = ?, marca = ?, descripcion = ?, imagen = ?,
                precio_costo = ?, precio = ?, stock_minimo = ?, idcategoria = ?, idproveedor = ?
             WHERE idproducto = ?"
        );
        return $stmt->execute([
            $d['codigo'] ?: null,
            $d['nombreproducto'],
            $d['marca'] ?: null,
            $d['descripcion'] ?: null,
            $d['imagen'],
            $d['precio_costo'] ?? 0,
            $d['precio'],
            $d['stock_minimo'] ?? 5,
            $d['idcategoria'],
            $d['idproveedor'],
            $id,
        ]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM producto WHERE idproducto = ?");
        return $stmt->execute([$id]);
    }

    public function actualizarStock(int $id, int $nuevoStock): bool {
        $stmt = $this->db->prepare("UPDATE producto SET stock = ? WHERE idproducto = ?");
        return $stmt->execute([$nuevoStock, $id]);
    }

    public function contar(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM producto")->fetchColumn();
    }
}
