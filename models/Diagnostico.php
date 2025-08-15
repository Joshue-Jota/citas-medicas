<?php
require_once 'config/Database.php';

class Diagnostico {
    private $conn;
    private $table = "diagnostico";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getByCita($id_cita) {
        $query = "SELECT * FROM {$this->table} WHERE id_cita = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id_cita]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO {$this->table} (id_cita, descripcion, receta) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$data['id_cita'], $data['descripcion'], $data['receta']]);
    }

    public function update($id, $data) {
        $query = "UPDATE {$this->table} SET descripcion = ?, receta = ? WHERE id_diagnostico = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$data['descripcion'], $data['receta'], $id]);
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id_diagnostico = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
