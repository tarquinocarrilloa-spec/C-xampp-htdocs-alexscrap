<?php
require_once __DIR__ . '/BaseModel.php';

class Proveedor extends BaseModel {

    public function obtenerTodos(): array {
        return $this->db->query("SELECT * FROM proveedor ORDER BY nombre")->fetchAll();
    }

    public function obtenerPorId(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM proveedor WHERE idproveedor = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function crear(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO proveedor (nombre, telefono, direccion, email) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([
            trim($data['nombre']),
            trim($data['telefono'] ?? ''),
            trim($data['direccion'] ?? ''),
            trim($data['email'] ?? '')
        ]);
    }

    public function actualizar(array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE proveedor SET nombre=?, telefono=?, direccion=?, email=? WHERE idproveedor=?"
        );
        return $stmt->execute([
            trim($data['nombre']),
            trim($data['telefono'] ?? ''),
            trim($data['direccion'] ?? ''),
            trim($data['email'] ?? ''),
            $data['idproveedor']
        ]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM proveedor WHERE idproveedor = ?");
        return $stmt->execute([$id]);
    }

    public function tieneProductos(int $id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM producto WHERE idproveedor = ?");
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }
}
