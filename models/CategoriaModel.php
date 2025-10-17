<?php
require_once __DIR__ . '/../config/conexion.php';

class CategoriaModel {
    public function all(): array {
        $sql  = "SELECT id, categoria FROM categorias ORDER BY id DESC";
        $stmt = db()->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create(string $nombre): bool {
        $sql  = "INSERT INTO categorias (categoria) VALUES (?)";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('s', $nombre);
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $sql  = "DELETE FROM categorias WHERE id = ?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function find(int $id): ?array {
        $stmt = db()->prepare("SELECT id, categoria FROM categorias WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $r = $stmt->get_result();
        return $r->num_rows ? $r->fetch_assoc() : null;
    }

    public function update(int $id, string $nombre): bool {
        $stmt = db()->prepare("UPDATE categorias SET categoria=? WHERE id=?");
        $stmt->bind_param('si', $nombre, $id);
        return $stmt->execute();
    }

}
