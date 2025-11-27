<?php
require_once __DIR__ . '/../models/Favorito.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils/Response.php';

class FavoritoController {

    private $favorito;
    private $user;

    public function __construct() {
        $this->favorito = new Favorito();
        $this->user = new User();
    }

    // Validar token y obtener ID de usuario
    private function validarToken(?string $token): ?int {
        if (!$token) return null;
        $u = $this->user->findByToken($token);
        return $u ? (int)$u['id'] : null;
    }

    // Listar favoritos del usuario
    public function listar(?string $token): void {
        $id_usuario = $this->validarToken($token);
        if (!$id_usuario) {
            Response::json(['mensaje' => 'No autorizado'], 403);
            return;
        }

        $productos = $this->favorito->obtenerFavoritos($id_usuario);
        Response::json(['productos' => $productos], 200);
    }

    // Agregar producto a favoritos
    public function agregar(?string $token, array $data): void {
        $id_usuario = $this->validarToken($token);
        if (!$id_usuario) {
            Response::json(['mensaje' => 'No autorizado'], 403);
            return;
        }

        if (!isset($data['id_producto'])) {
            Response::json(['mensaje' => 'id_producto requerido'], 400);
            return;
        }

        $ok = $this->favorito->agregarFavorito($id_usuario, (int)$data['id_producto']);
        Response::json([
            'success' => (bool)$ok,
            'mensaje' => $ok ? 'Producto agregado a favoritos' : 'El producto ya estaba en favoritos'
        ], $ok ? 201 : 400);
    }

    // Eliminar producto de favoritos

public function eliminar(?string $token, array $data): void {
    $id_usuario = $this->validarToken($token);

    if (!$id_usuario) {
        Response::json(['mensaje' => 'No autorizado'], 403);
        return;
    }

    if (!isset($data['id_producto'])) {
        Response::json(['mensaje' => 'id_producto requerido'], 400);
        return;
    }

    $id_producto = (int)$data['id_producto'];

    // eliminar en el modelo
    $ok = $this->favorito->eliminarFavorito($id_usuario, $id_producto);

    Response::json([
        'success' => (bool)$ok,
        'mensaje' => $ok
            ? 'Producto eliminado de favoritos'
            : 'El producto no estaba en favoritos'
    ], $ok ? 200 : 400);
}

/* 
public function eliminar($id_producto)
{
    $id_usuario = $this->authUser["id"];

    $sql = "DELETE FROM favoritos WHERE id_usuario = :id_usuario AND id_producto = :id_producto";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(":id_usuario", $id_usuario);
    $stmt->bindParam(":id_producto", $id_producto);

    if ($stmt->execute()) {
        return Response::json([
            "success" => true,
            "mensaje" => "Producto eliminado de favoritos"
        ]);
    }

    return Response::json([
        "success" => false,
        "mensaje" => "No se pudo eliminar"
    ]);
}*/


}


    

?>