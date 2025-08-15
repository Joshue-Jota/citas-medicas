<?php

require_once 'models/Rol.php';
class RolController {

    private $model;

    public function __construct() {
        $this->model = new Rol();
    }

    public function index() {
        $roles = $this->model->getRol();
        require_once 'views/roles/Inicio.php';//lista de roles
    }

    public function crear() {
        require_once 'views/roles/Crear.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $menus = $_POST['menus'] ?? [];
            $submenus = $_POST['submenus'] ?? [];
            $permisos = $_POST['permisos'] ?? [];

            // 1. Crear el perfil
            $this->model->create(['nombre' => $nombre]);
            $id_perfil = $this->model->getLastId(); // Método adicional en el modelo para obtener el último id

            // 2. Insertar permisos
            require_once 'config/Database.php';
            $db = new Database();
            $conn = $db->getConnection();

            $stmt = $conn->prepare("INSERT INTO permiso (id_perfil, id_menu, id_sub_menu, id_accion) VALUES (?, ?, ?, ?)");

            foreach ($permisos as $permiso) {
                list($id_menu, $id_submenu, $id_accion) = explode('_', $permiso);
                $stmt->execute([$id_perfil, $id_menu, $id_submenu, $id_accion]);
            }

            header('Location: index.php?accion=rol');
            exit;
        }
    }



    public function editar(){
        $id = $_GET['id'];
        $rol = $this->model->getRolById($id);
        require_once 'views/roles/Editar.php';
    }

    // En tu controlador de roles
    public function actualizar() {
        $db = new Database();
        $conn = $db->getConnection();
        
        $id_perfil = $_POST['id_perfil'];
        $nombre = $_POST['nombre'];
        $permisos = isset($_POST['permisos']) ? $_POST['permisos'] : [];
        
        try {
            // Iniciar transacción
            $conn->beginTransaction();
            
            // Actualizar nombre del perfil
            $stmt = $conn->prepare("UPDATE perfil SET nombre = ? WHERE id_perfil = ?");
            $stmt->execute([$nombre, $id_perfil]);
            
            // Eliminar permisos antiguos
            $conn->query("DELETE FROM permiso WHERE id_perfil = $id_perfil");
            
            // Insertar nuevos permisos
            $stmt = $conn->prepare("INSERT INTO permiso (id_perfil, id_menu, id_sub_menu, id_accion) VALUES (?, ?, ?, ?)");
            
            foreach ($permisos as $permiso) {
                list($id_menu, $id_sub_menu, $id_accion) = explode('_', $permiso);
                $stmt->execute([$id_perfil, $id_menu, $id_sub_menu, $id_accion]);
            }
            
            $conn->commit();
            header("Location: index.php?accion=rol&mensaje=Perfil actualizado correctamente");
        } catch (PDOException $e) {
            $conn->rollBack();
            header("Location: index.php?accion=editar_rol&id=$id_perfil&error=Error al actualizar el perfil");
        }
    }

    public function eliminar() {
        $id = $_GET['id'];
        
        if ($this->model->delete($id)) {
            header('Location: index.php?accion=rol&mensaje=Perfil eliminado correctamente');
        } else {
            header('Location: index.php?accion=rol&error=No se pudo eliminar el perfil');
        }
        exit();
    }

    


}

?>