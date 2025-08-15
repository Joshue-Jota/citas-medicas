<?php

require_once 'config/Database.php';

class Rol {


        private $conn;

        private $tableusu = "usuario";
        private $tablerecu = "recuperar_contrasena";
        private $tableperm = "permiso";
        private $tableperf = "perfil";
        private $tableacc = "acciones";
        private $tablecita = "cita";
        private $tablediag = "diagnostico";
        private $tabledisp = "disponibilidad";
        private $tableesp = "especialidad";
        private $tablehis = "historial_clinico";
        private $tablemees = "medico_especialidad";
        private $tablemen = "menu";
        private $tablesub = "sub_menu";
        private $tablesubacc = "sub_menu_accion";
        private $tabletrata = "tratamiento";
        private $tabletri = "triaje";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getRol() {
        $query = "SELECT * FROM " . $this->tableperf;
        // If you want to fetch from the rol table, change $this->table to 'rol'
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRolById($id) {
        $query = "SELECT * FROM " . $this->tableperf . " WHERE id_perfil = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->tableperf . " (nombre) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $data['nombre']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->tableperf . " SET nombre = ? WHERE id_perfil = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $data['nombre']);
        $stmt->bindParam(2, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        try {
            // Iniciar transacción para asegurar la integridad de los datos
            $this->conn->beginTransaction();
            
            // Primero eliminar todos los permisos asociados al perfil
            $queryPermisos = "DELETE FROM permiso WHERE id_perfil = ?";
            $stmtPermisos = $this->conn->prepare($queryPermisos);
            $stmtPermisos->bindParam(1, $id);
            $stmtPermisos->execute();
            
            // Luego eliminar el perfil
            $queryPerfil = "DELETE FROM " . $this->tableperf . " WHERE id_perfil = ?";
            $stmtPerfil = $this->conn->prepare($queryPerfil);
            $stmtPerfil->bindParam(1, $id);
            $stmtPerfil->execute();
            
            // Confirmar la transacción
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            // En caso de error, revertir la transacción
            $this->conn->rollBack();
            // Opcional: puedes registrar el error o lanzar una excepción
            return false;
        }
    }

    public function getLastId() {
    return $this->conn->lastInsertId();
    }

}

?>