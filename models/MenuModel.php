<?php
require_once __DIR__ . '/../config/Database.php';

class MenuModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function obtenerMenuPorPerfil($idPerfil) {
        $sql = "SELECT m.nombre AS menu, sm.nombre AS submenu, sm.id_sub_menu 
                FROM permiso p 
                JOIN menu m ON m.id_menu = p.id_menu 
                JOIN sub_menu sm ON sm.id_sub_menu = p.id_sub_menu 
                WHERE p.id_perfil = ? 
                GROUP BY m.nombre, sm.nombre, sm.id_sub_menu";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idPerfil]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerAccionesPorSubmenu($idPerfil, $idSubmenu) {
        $sql = "SELECT a.nombre 
                FROM permiso p 
                JOIN acciones a ON a.id_accion = p.id_accion 
                WHERE p.id_perfil = ? AND p.id_sub_menu = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idPerfil, $idSubmenu]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
