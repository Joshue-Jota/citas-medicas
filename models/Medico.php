<?php
require_once 'config/Database.php';

class Medico {
    private $conn;
    private $table = 'medico';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT id_medico, nombre FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>