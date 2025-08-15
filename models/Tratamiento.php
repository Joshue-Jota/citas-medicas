<?php
require_once 'config/Database.php';

class Tratamiento {
    private $conn;
    private $table = "tratamiento";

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
        $query = "INSERT INTO {$this->table} 
                  (id_cita, nombre, descripcion, duracion, fecha_inicio, fecha_fin, observaciones)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['id_cita'],
            $data['nombre'],
            $data['descripcion'],
            $data['duracion'],
            $data['fecha_inicio'],
            $data['fecha_fin'],
            $data['observaciones']
        ]);
    }

    public function update($id, $data) {
        $query = "UPDATE {$this->table} 
                  SET nombre = ?, descripcion = ?, duracion = ?, fecha_inicio = ?, fecha_fin = ?, observaciones = ?
                  WHERE id_tratamiento = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['duracion'],
            $data['fecha_inicio'],
            $data['fecha_fin'],
            $data['observaciones'],
            $id
        ]);
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id_tratamiento = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
