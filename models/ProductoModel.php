<?php
require_once __DIR__ . '/../config/conexion.php';

class ProductoModel {
    public function allWithCategory(): array {
        $sql = "SELECT p.id, p.nombre, p.descripcion, p.precio_normal, p.precio_rebajado,
                       p.cantidad, p.imagen, c.categoria
                FROM productos p
                INNER JOIN categorias c ON c.id = p.id_categoria
                ORDER BY p.id DESC";
        $stmt = db()->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create(array $p): bool {
        $sql = "INSERT INTO productos(nombre, descripcion, precio_normal, precio_rebajado, cantidad, imagen, id_categoria)
                VALUES (?,?,?,?,?,?,?)";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('sssddsi',
            $p['nombre'],
            $p['descripcion'],
            $p['precio_normal'],
            $p['precio_rebajado'],
            $p['cantidad'],
            $p['imagen'],
            $p['id_categoria']
        );
        return $stmt->execute();
    }

    public function delete(int $id): ?string {
        $img = null;

        $stmt = db()->prepare("SELECT imagen FROM productos WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($row = $stmt->get_result()->fetch_assoc()) {
            $img = $row['imagen'] ?? null;
        }

        $stmt = db()->prepare("DELETE FROM productos WHERE id=?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();

        return $ok ? $img : null;
    }

    public function find(int $id): ?array {
        $stmt = db()->prepare("SELECT id, nombre, descripcion, precio_normal, precio_rebajado, cantidad, imagen, id_categoria FROM productos WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $r = $stmt->get_result();
        return $r->num_rows ? $r->fetch_assoc() : null;
    }

    public function update(array $p): bool {
        // Si viene imagen nueva (string no vacío), la actualiza también
        if (!empty($p['imagen'])) {
            $sql = "UPDATE productos
                    SET nombre=?, descripcion=?, precio_normal=?, precio_rebajado=?, cantidad=?, imagen=?, id_categoria=?
                    WHERE id=?";
            $stmt = db()->prepare($sql);
            $stmt->bind_param('sssddsii',
                $p['nombre'], $p['descripcion'], $p['precio_normal'], $p['precio_rebajado'],
                $p['cantidad'], $p['imagen'], $p['id_categoria'], $p['id']
            );
        } else {
            $sql = "UPDATE productos
                    SET nombre=?, descripcion=?, precio_normal=?, precio_rebajado=?, cantidad=?, id_categoria=?
                    WHERE id=?";
            $stmt = db()->prepare($sql);
            $stmt->bind_param('sssddii',
                $p['nombre'], $p['descripcion'], $p['precio_normal'], $p['precio_rebajado'],
                $p['cantidad'], $p['id_categoria'], $p['id']
            );
        }
        return $stmt->execute();
    }

}
