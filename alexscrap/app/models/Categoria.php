<?php
require_once __DIR__ . '/BaseModel.php';

class Categoria extends BaseModel {

    public function obtenerTodas(): array {
        return $this->db->query(
            "SELECT c.*, COUNT(p.idproducto) AS total_productos
             FROM categoria c
             LEFT JOIN producto p ON p.idcategoria = c.idcategoria
             GROUP BY c.idcategoria
             ORDER BY c.nombrecat"
        )->fetchAll();
    }

    /** Solo las activas — para el <select> del formulario de productos */
    public function obtenerActivas(): array {
        return $this->db->query(
            "SELECT * FROM categoria WHERE activo = 1 ORDER BY nombrecat"
        )->fetchAll();
    }

    public function buscar(string $q): array {
        $stmt = $this->db->prepare(
            "SELECT c.*, COUNT(p.idproducto) AS total_productos
             FROM categoria c
             LEFT JOIN producto p ON p.idcategoria = c.idcategoria
             WHERE c.nombrecat LIKE ?
             GROUP BY c.idcategoria
             ORDER BY c.nombrecat"
        );
        $stmt->execute(["%$q%"]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM categoria WHERE idcategoria = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** true si YA existe una categoría con ese nombre (sin distinguir mayúsc./minúsc.) */
    public function existePorNombre(string $nombre, ?int $excluirId = null): bool {
        $sql = "SELECT COUNT(*) FROM categoria WHERE LOWER(nombrecat) = LOWER(?)";
        $params = [$nombre];
        if ($excluirId !== null) { $sql .= " AND idcategoria != ?"; $params[] = $excluirId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function crear(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO categoria (nombrecat, descripcion) VALUES (?, ?)"
        );
        $stmt->execute([$d['nombrecat'], $d['descripcion'] ?: null]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): bool {
        $stmt = $this->db->prepare(
            "UPDATE categoria SET nombrecat = ?, descripcion = ? WHERE idcategoria = ?"
        );
        return $stmt->execute([$d['nombrecat'], $d['descripcion'] ?: null, $id]);
    }

    public function alternarActivo(int $id): bool {
        $stmt = $this->db->prepare(
            "UPDATE categoria SET activo = NOT activo WHERE idcategoria = ?"
        );
        return $stmt->execute([$id]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM categoria WHERE idcategoria = ?");
        return $stmt->execute([$id]);
    }

    public function tieneProductos(int $id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM producto WHERE idcategoria = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }

    public function contar(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM categoria")->fetchColumn();
    }
}
