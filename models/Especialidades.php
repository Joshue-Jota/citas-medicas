<?php
require_once 'config/Database.php';

class Especialidades {

    private $conn;

    private $table_especialidad = "especialidad";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getEspecialidad(){
        $query = "SELECT * FROM " . $this->table_especialidad;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data){
        $query = "INSERT INTO " . $this->table_especialidad . " (nombre) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $data);
        return $stmt->execute();
    }

    public function getEspecialidadById($id){
        $query = "SELECT * FROM " . $this->table_especialidad . " WHERE id_especialidad = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data){
        $query = "UPDATE " . $this->table_especialidad . " SET nombre = ? WHERE id_especialidad = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $data['nombre']);
        $stmt->bindParam(2, $id);
        return $stmt->execute();
    }

    public function delete($id){
        $query = "DELETE FROM " . $this->table_especialidad . " WHERE id_especialidad = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }
}
?>