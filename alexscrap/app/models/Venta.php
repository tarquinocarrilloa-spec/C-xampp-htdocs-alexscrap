<?php
require_once __DIR__ . '/BaseModel.php';

class Venta extends BaseModel {

    public function obtenerTodas(): array {
        return $this->db->query(
            "SELECT v.*,
                    CONCAT(c.nombre,' ',c.apellido) AS cliente_nombre,
                    u.nombre AS vendedor,
                    (SELECT MAX(CASE WHEN dv.cantidad >= " . VENTA_MAYOR_UMBRAL . " THEN 1 ELSE 0 END)
                       FROM detalleventa dv WHERE dv.idventa = v.idventa) AS es_mayor
             FROM venta v
             LEFT JOIN cliente c ON v.idcliente = c.idcliente
             LEFT JOIN usuario u ON v.idusuario = u.idusuario
             ORDER BY v.fecha DESC"
        )->fetchAll();
    }

    public function obtenerPorId(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT v.*,
                    CONCAT(c.nombre,' ',c.apellido) AS cliente_nombre,
                    c.telefono AS cliente_tel,
                    u.nombre AS vendedor
             FROM venta v
             LEFT JOIN cliente c ON v.idcliente = c.idcliente
             LEFT JOIN usuario u ON v.idusuario = u.idusuario
             WHERE v.idventa = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function detalle(int $id): array {
        $stmt = $this->db->prepare(
            "SELECT dv.*, p.nombreproducto, p.marca, p.imagen, c.nombrecat
             FROM detalleventa dv
             LEFT JOIN producto  p ON dv.idproducto  = p.idproducto
             LEFT JOIN categoria c ON p.idcategoria   = c.idcategoria
             WHERE dv.idventa = ?
             ORDER BY p.nombreproducto"
        );
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public function crear(array $venta, array $items): int {
        $this->db->beginTransaction();
        try {
            // Insertar venta
            $stmt = $this->db->prepare(
                "INSERT INTO venta (idcliente, idusuario, total, observacion)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([
                $venta['idcliente'],
                $venta['idusuario'],
                $venta['total'],
                $venta['observacion'] ?? null,
            ]);
            $idventa = (int) $this->db->lastInsertId();

            // Insertar detalles y actualizar stock
            $stmtDet = $this->db->prepare(
                "INSERT INTO detalleventa (idventa, idproducto, cantidad, preciounitario, subtotal)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmtStock = $this->db->prepare(
                "UPDATE producto SET stock = stock - ? WHERE idproducto = ? AND stock >= ?"
            );
            $stmtStockCheck = $this->db->prepare(
                "SELECT stock FROM producto WHERE idproducto = ?"
            );
            $stmtInv = $this->db->prepare(
                "INSERT INTO inventario (idproducto, tipo, cantidad, stockactual, referencia, idusuario)
                 VALUES (?, 'SALIDA', ?, ?, ?, ?)"
            );

            foreach ($items as $item) {
                $idprod   = (int)$item['idproducto'];
                $cantidad = (int)$item['cantidad'];
                $precio   = (float)$item['preciounitario'];
                $subtotal = $cantidad * $precio;

                // Verificar stock disponible — el sistema descuenta el stock
                // automáticamente al confirmar la venta, no hace falta
                // actualizarlo a mano.
                $stmtStockCheck->execute([$idprod]);
                $stockActual = (int)$stmtStockCheck->fetchColumn();
                if ($stockActual < $cantidad) {
                    throw new Exception("Stock insuficiente para el producto ID $idprod");
                }

                $stmtDet->execute([$idventa, $idprod, $cantidad, $precio, $subtotal]);
                $stmtStock->execute([$cantidad, $idprod, $cantidad]);

                $nuevoStock = $stockActual - $cantidad;
                $stmtInv->execute([$idprod, $cantidad, $nuevoStock, "Ticket #$idventa", $venta['idusuario'] ?? null]);
            }

            $this->db->commit();
            return $idventa;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /* ---- Métricas ---- */
    public function sumaHoy(): float {
        return (float) $this->db->query(
            "SELECT COALESCE(SUM(total),0) FROM venta WHERE DATE(fecha) = CURDATE()"
        )->fetchColumn();
    }

    public function contarHoy(): int {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM venta WHERE DATE(fecha) = CURDATE()"
        )->fetchColumn();
    }

    public function sumaMes(): float {
        return (float) $this->db->query(
            "SELECT COALESCE(SUM(total),0) FROM venta
             WHERE MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW())"
        )->fetchColumn();
    }

    public function contarMes(): int {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM venta
             WHERE MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW())"
        )->fetchColumn();
    }

    public function sumaTotal(): float {
        return (float) $this->db->query(
            "SELECT COALESCE(SUM(total),0) FROM venta"
        )->fetchColumn();
    }

    public function ultimas(int $n = 5): array {
        $stmt = $this->db->prepare(
            "SELECT v.*, CONCAT(c.nombre,' ',c.apellido) AS cliente_nombre,
                    u.nombre AS vendedor
             FROM venta v
             LEFT JOIN cliente c ON v.idcliente = c.idcliente
             LEFT JOIN usuario u ON v.idusuario = u.idusuario
             ORDER BY v.fecha DESC LIMIT ?"
        );
        $stmt->execute([$n]);
        return $stmt->fetchAll();
    }

    public function topProductos(int $n = 5): array {
        $stmt = $this->db->prepare(
            "SELECT p.nombreproducto, p.marca, SUM(dv.cantidad) AS unidades,
                    SUM(dv.subtotal) AS ingresos
             FROM detalleventa dv
             LEFT JOIN producto p ON dv.idproducto = p.idproducto
             GROUP BY dv.idproducto
             ORDER BY unidades DESC LIMIT ?"
        );
        $stmt->execute([$n]);
        return $stmt->fetchAll();
    }

    /**
     * Ranking de productos más / menos vendidos, con filtro de período.
     * $periodo: 'hoy' | 'semana' | 'mes' | 'anio' | 'todo'
     * Solo incluye productos con al menos 1 unidad vendida en el período.
     */
    public function rankingProductos(string $periodo = 'todo'): array {
        $where = match ($periodo) {
            'hoy'    => 'WHERE DATE(v.fecha) = CURDATE()',
            'semana' => 'WHERE YEARWEEK(v.fecha, 1) = YEARWEEK(CURDATE(), 1)',
            'mes'    => 'WHERE MONTH(v.fecha) = MONTH(NOW()) AND YEAR(v.fecha) = YEAR(NOW())',
            'anio'   => 'WHERE YEAR(v.fecha) = YEAR(NOW())',
            default  => '',
        };

        $stmt = $this->db->prepare(
            "SELECT p.idproducto, p.nombreproducto, p.marca, p.imagen, p.codigo,
                    c.nombrecat,
                    SUM(dv.cantidad) AS unidades,
                    SUM(dv.subtotal) AS ingresos
             FROM detalleventa dv
             JOIN venta v ON dv.idventa = v.idventa
             LEFT JOIN producto  p ON dv.idproducto = p.idproducto
             LEFT JOIN categoria c ON p.idcategoria  = c.idcategoria
             $where
             GROUP BY dv.idproducto
             ORDER BY unidades DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* ---- Métodos por usuario (rol VENDEDOR) ---- */
    public function obtenerPorUsuario(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT v.*,
                    CONCAT(c.nombre,' ',c.apellido) AS cliente_nombre,
                    u.nombre AS vendedor,
                    (SELECT MAX(CASE WHEN dv.cantidad >= " . VENTA_MAYOR_UMBRAL . " THEN 1 ELSE 0 END)
                       FROM detalleventa dv WHERE dv.idventa = v.idventa) AS es_mayor
             FROM venta v
             LEFT JOIN cliente c ON v.idcliente = c.idcliente
             LEFT JOIN usuario u ON v.idusuario = u.idusuario
             WHERE v.idusuario = ?
             ORDER BY v.fecha DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function sumaHoyPorUsuario(int $userId): float {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(total),0) FROM venta WHERE DATE(fecha) = CURDATE() AND idusuario = ?"
        );
        $stmt->execute([$userId]);
        return (float) $stmt->fetchColumn();
    }

    public function sumaMesPorUsuario(int $userId): float {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(total),0) FROM venta
             WHERE MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW()) AND idusuario = ?"
        );
        $stmt->execute([$userId]);
        return (float) $stmt->fetchColumn();
    }

    public function sumaTotalPorUsuario(int $userId): float {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(total),0) FROM venta WHERE idusuario = ?"
        );
        $stmt->execute([$userId]);
        return (float) $stmt->fetchColumn();
    }

    public function ultimasPorUsuario(int $userId, int $n = 5): array {
        $stmt = $this->db->prepare(
            "SELECT v.*, CONCAT(c.nombre,' ',c.apellido) AS cliente_nombre
             FROM venta v
             LEFT JOIN cliente c ON v.idcliente = c.idcliente
             WHERE v.idusuario = ?
             ORDER BY v.fecha DESC LIMIT ?"
        );
        $stmt->execute([$userId, $n]);
        return $stmt->fetchAll();
    }
}
