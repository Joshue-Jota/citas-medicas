<?php
require_once 'config/Database.php';

class Triaje {
    private $conn;
    private $table = "triaje";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Obtener todos los triajes con nombre del paciente
    public function getTriajes() {
        $query = "SELECT t.*, u.nombre AS nombre_paciente
                  FROM triaje t
                  LEFT JOIN usuario u ON t.id_paciente = u.id_usuario
                  ORDER BY t.fecha DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear un nuevo registro de triaje
    public function create($data) {
        $query = "INSERT INTO triaje (id_paciente, clasificacion, observaciones, frecuencia_cardiaca, presion_arterial, frecuencia_respiratoria, saturacion_oxigeno)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['id_paciente'],
            $data['clasificacion'],
            $data['observaciones'],
            $data['frecuencia_cardiaca'],
            $data['presion_arterial'],
            $data['frecuencia_respiratoria'],
            $data['saturacion_oxigeno']
        ]);
    }

    // Obtener triaje por ID
    public function getById($id) {
        $query = "SELECT * FROM triaje WHERE id_triaje = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar
    public function update($id, $data) {
        $query = "UPDATE triaje SET id_paciente = ?, clasificacion = ?, observaciones = ?, frecuencia_cardiaca = ?, presion_arterial = ?, frecuencia_respiratoria = ?, saturacion_oxigeno = ?
                  WHERE id_triaje = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['id_paciente'],
            $data['clasificacion'],
            $data['observaciones'],
            $data['frecuencia_cardiaca'],
            $data['presion_arterial'],
            $data['frecuencia_respiratoria'],
            $data['saturacion_oxigeno'],
            $id
        ]);
    }

    // Eliminar
    public function delete($id) {
        $query = "DELETE FROM triaje WHERE id_triaje = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
