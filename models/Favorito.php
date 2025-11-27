<?php
require_once __DIR__ . '/../core/Model.php';

class Favorito extends Model {

    // Obtener todos los favoritos de un usuario
    public function obtenerFavoritos(int $id_usuario): array {
        $stmt = $this->db->prepare("
            SELECT f.id, f.id_producto, p.nombre, p.imagen
            FROM favoritos f
            JOIN products p ON f.id_producto = p.id
            WHERE f.id_usuario = ?
        ");
        $stmt->execute([$id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Agregar un producto a favoritos
    public function agregarFavorito(int $id_usuario, int $id_producto): bool {
        // Evitar duplicados
        $stmt = $this->db->prepare("
            SELECT id FROM favoritos 
            WHERE id_usuario = ? AND id_producto = ?
        ");
        $stmt->execute([$id_usuario, $id_producto]);
        if ($stmt->fetch()) return false;

        // Insertar nuevo favorito
        $stmt = $this->db->prepare("
            INSERT INTO favoritos (id_usuario, id_producto) 
            VALUES (?, ?)
        ");
        return $stmt->execute([$id_usuario, $id_producto]);
    }

    // Eliminar producto de favoritos
    public function eliminarFavorito(int $id_usuario, int $id_producto): bool {
        $del = $this->db->prepare("
            DELETE FROM favoritos
            WHERE id_usuario = ? AND id_producto = ?
        ");
        return $del->execute([$id_usuario, $id_producto]);
    }
}
?>