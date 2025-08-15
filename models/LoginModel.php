<?php 
require_once __DIR__ . '/../config/Database.php';

class LoginModel {
    public function validarUsuario($correo, $clave) {
        $db = new Database();
        $conexion = $db->getConnection();
        
        $stmt = $conexion->prepare("SELECT * FROM usuario WHERE correo = ? AND clave = ?"); 
        $stmt->execute([$correo, $clave]); 
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } 

    public function validarUsuarioPorId($id_usuario, $clave) {
    $db = new Database();
    $conexion = $db->getConnection();
    
    $stmt = $conexion->prepare("SELECT * FROM usuario WHERE id_usuario = ? AND clave = ?");
    $stmt->execute([$id_usuario, $clave]); 
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function actualizarClave($id_usuario, $clave_nueva) {
    $db = new Database();
    $conexion = $db->getConnection();
    
    $stmt = $conexion->prepare("UPDATE usuario SET clave = ?, requiere_cambio = 0 WHERE id_usuario = ?");
    return $stmt->execute([$clave_nueva, $id_usuario]);
}
}
