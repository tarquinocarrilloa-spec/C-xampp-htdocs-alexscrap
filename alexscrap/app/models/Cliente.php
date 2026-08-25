<?php
require_once __DIR__ . '/BaseModel.php';

class Cliente extends BaseModel {

    public function obtenerTodos(): array {
        return $this->db->query(
            "SELECT c.*, COUNT(v.idventa) AS total_compras,
                    COALESCE(SUM(v.total), 0) AS total_gastado
             FROM cliente c
             LEFT JOIN venta v ON c.idcliente = v.idcliente
             GROUP BY c.idcliente
             ORDER BY c.nombre, c.apellido"
        )->fetchAll();
    }

    public function obtenerPorId(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM cliente WHERE idcliente = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function crear(array $data): int|false {
        $stmt = $this->db->prepare(
            "INSERT INTO cliente (nombre, apellido, telefono, direccion, email)
             VALUES (?, ?, ?, ?, ?)"
        );
        $ok = $stmt->execute([
            trim($data['nombre']),
            trim($data['apellido']),
            trim($data['telefono'] ?? ''),
            trim($data['direccion'] ?? ''),
            trim($data['email'] ?? ''),
        ]);
        return $ok ? (int) $this->db->lastInsertId() : false;
    }

    public function actualizar(array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE cliente SET nombre=?, apellido=?, telefono=?, direccion=?, email=?
             WHERE idcliente=?"
        );
        return $stmt->execute([
            trim($data['nombre']),
            trim($data['apellido']),
            trim($data['telefono'] ?? ''),
            trim($data['direccion'] ?? ''),
            trim($data['email'] ?? ''),
            (int)$data['idcliente'],
        ]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM cliente WHERE idcliente = ?");
        return $stmt->execute([$id]);
    }
}
