<?php
require_once __DIR__ . '/BaseModel.php';

class Inventario extends BaseModel {

    public function obtenerTodos(int $limit = 100): array {
        $stmt = $this->db->prepare(
            "SELECT i.*, p.nombreproducto, p.marca, p.codigo, c.nombrecat,
                    u.nombre AS usuario_nombre
             FROM inventario i
             LEFT JOIN producto  p ON i.idproducto  = p.idproducto
             LEFT JOIN categoria c ON p.idcategoria  = c.idcategoria
             LEFT JOIN usuario   u ON i.idusuario     = u.idusuario
             ORDER BY i.fecha DESC LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function obtenerPorProducto(int $idproducto): array {
        $stmt = $this->db->prepare(
            "SELECT i.*, u.nombre AS usuario_nombre
             FROM inventario i
             LEFT JOIN usuario u ON i.idusuario = u.idusuario
             WHERE i.idproducto = ? ORDER BY i.fecha DESC"
        );
        $stmt->execute([$idproducto]);
        return $stmt->fetchAll();
    }

    /** Entrada de stock (compra, reposición, alta de producto, devolución, etc.) */
    public function registrarEntrada(int $idproducto, int $cantidad, ?string $referencia = null, ?int $idusuario = null): bool {
        return $this->registrarMovimiento($idproducto, 'ENTRADA', $cantidad, $referencia, $idusuario);
    }

    /** Salida de stock (venta, merma, producto dañado, uso interno, etc.) */
    public function registrarSalida(int $idproducto, int $cantidad, ?string $referencia = null, ?int $idusuario = null): bool {
        return $this->registrarMovimiento($idproducto, 'SALIDA', $cantidad, $referencia, $idusuario);
    }

    /**
     * Ajuste manual: fija el stock a un valor exacto (ej. después de un
     * conteo físico) en vez de sumar/restar una cantidad.
     */
    public function registrarAjuste(int $idproducto, int $stockNuevo, ?string $referencia = null, ?int $idusuario = null): bool {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("SELECT stock FROM producto WHERE idproducto = ? FOR UPDATE");
            $stmt->execute([$idproducto]);
            $stockActual = $stmt->fetchColumn();
            if ($stockActual === false) throw new Exception('Producto no encontrado.');

            $diferencia = $stockNuevo - (int) $stockActual;

            $this->db->prepare("UPDATE producto SET stock = ? WHERE idproducto = ?")
                     ->execute([$stockNuevo, $idproducto]);

            $this->db->prepare(
                "INSERT INTO inventario (idproducto, tipo, cantidad, stockactual, referencia, idusuario)
                 VALUES (?, 'AJUSTE', ?, ?, ?, ?)"
            )->execute([$idproducto, $diferencia, $stockNuevo, $referencia ?: 'Ajuste manual de inventario', $idusuario]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Lógica común de ENTRADA/SALIDA — suma o resta `cantidad` al stock actual */
    private function registrarMovimiento(int $idproducto, string $tipo, int $cantidad, ?string $referencia, ?int $idusuario): bool {
        if ($cantidad <= 0) throw new Exception('La cantidad debe ser mayor a 0.');

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("SELECT stock FROM producto WHERE idproducto = ? FOR UPDATE");
            $stmt->execute([$idproducto]);
            $stockActual = $stmt->fetchColumn();
            if ($stockActual === false) throw new Exception('Producto no encontrado.');
            $stockActual = (int) $stockActual;

            if ($tipo === 'SALIDA' && $cantidad > $stockActual) {
                throw new Exception("No hay suficiente stock disponible (stock actual: $stockActual).");
            }

            $nuevoStock = $tipo === 'ENTRADA' ? $stockActual + $cantidad : $stockActual - $cantidad;

            $this->db->prepare("UPDATE producto SET stock = ? WHERE idproducto = ?")
                     ->execute([$nuevoStock, $idproducto]);

            $this->db->prepare(
                "INSERT INTO inventario (idproducto, tipo, cantidad, stockactual, referencia, idusuario)
                 VALUES (?, ?, ?, ?, ?, ?)"
            )->execute([$idproducto, $tipo, $cantidad, $nuevoStock, $referencia, $idusuario]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
