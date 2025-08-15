<?php
require_once 'config/Database.php';

class Paciente {
    private $conn;
    private $table = 'paciente';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT id_paciente, nombre FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>