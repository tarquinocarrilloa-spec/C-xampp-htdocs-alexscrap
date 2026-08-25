<?php
require_once __DIR__ . '/BaseModel.php';

class Usuario extends BaseModel {

    public function obtenerPorUsuario(string $usuario): array|false {
        $stmt = $this->db->prepare("SELECT * FROM usuario WHERE usuario = ? AND activo = 1 LIMIT 1");
        $stmt->execute([$usuario]);
        return $stmt->fetch();
    }

    public function obtenerTodos(): array {
        return $this->db->query(
            "SELECT idusuario, nombre, usuario, rol, activo, creado_en FROM usuario ORDER BY nombre"
        )->fetchAll();
    }

    public function obtenerPorId(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT idusuario, nombre, usuario, rol, activo FROM usuario WHERE idusuario = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function usuarioExiste(string $usuario, int $excluir = 0): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM usuario WHERE usuario = ? AND idusuario != ?"
        );
        $stmt->execute([$usuario, $excluir]);
        return (bool) $stmt->fetchColumn();
    }

    public function crear(array $data): bool {
        $hash = password_hash($data['contrasena'], PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO usuario (nombre, usuario, contrasena, rol) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([
            trim($data['nombre']),
            trim($data['usuario']),
            $hash,
            $data['rol']
        ]);
    }

    public function actualizar(array $data): bool {
        if (!empty($data['contrasena'])) {
            $hash = password_hash($data['contrasena'], PASSWORD_BCRYPT);
            $stmt = $this->db->prepare(
                "UPDATE usuario SET nombre=?, usuario=?, contrasena=?, rol=?, activo=? WHERE idusuario=?"
            );
            return $stmt->execute([
                trim($data['nombre']),
                trim($data['usuario']),
                $hash,
                $data['rol'],
                $data['activo'] ?? 1,
                $data['idusuario']
            ]);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE usuario SET nombre=?, usuario=?, rol=?, activo=? WHERE idusuario=?"
            );
            return $stmt->execute([
                trim($data['nombre']),
                trim($data['usuario']),
                $data['rol'],
                $data['activo'] ?? 1,
                $data['idusuario']
            ]);
        }
    }

    public function eliminar(int $id): bool {
        // Desactivar en lugar de borrar para preservar historial
        $stmt = $this->db->prepare("UPDATE usuario SET activo = 0 WHERE idusuario = ?");
        return $stmt->execute([$id]);
    }
}
