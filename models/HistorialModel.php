<?php
require_once 'config/Database.php';

class HistorialModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getPacientes() {
        $query = "SELECT id_usuario, nombre, correo FROM usuario WHERE id_perfil = 8 ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   public function getHistorialIndividual($id_historial) {
    $query = "SELECT 
                h.id_historial,
                h.fecha AS fecha_historial,
                h.descripcion AS descripcion_historial,
                p.nombre AS nombre_paciente,
                c.motivo AS motivo_cita,
                c.fecha AS fecha_cita,
                t.id_triaje,
                t.presion_arterial,
                t.frecuencia_respiratoria,
                t.saturacion_oxigeno,
                t.frecuencia_cardiaca,
                t.observaciones AS observaciones_triaje,
                d.id_diagnostico,
                d.descripcion AS descripcion_diagnostico,
                -- Removido: d.observaciones ya que no existe en tu tabla
                tr.id_tratamiento,
                tr.nombre AS nombre_tratamiento,
                tr.descripcion AS descripcion_tratamiento,
                tr.duracion,
                tr.fecha_inicio,
                tr.fecha_fin,
                tr.observaciones
              FROM historial_clinico h
              JOIN usuario p ON h.id_paciente = p.id_usuario
              LEFT JOIN cita c ON h.id_cita = c.id_cita
              LEFT JOIN triaje t ON h.id_triaje = t.id_triaje
              LEFT JOIN diagnostico d ON h.id_cita = d.id_cita
              LEFT JOIN tratamiento tr ON h.id_tratamiento = tr.id_tratamiento
              WHERE h.id_historial = ?";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_historial);
    $stmt->execute();
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function getPacientePorCedula($cedula) {
    $query = "SELECT id_usuario, nombre, correo FROM usuario WHERE id_perfil = 8 AND cedula = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $cedula);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function getHistorialCompleto($id_paciente) {
    $query = "SELECT 
                h.id_historial,
                h.fecha AS fecha_historial,
                h.descripcion AS descripcion_historial,
                
                -- Datos del paciente
                p.nombre AS nombre_paciente,
                
                -- Datos de la cita
                c.id_cita,
                c.fecha AS fecha_cita,
                c.hora AS hora_cita,
                c.motivo AS motivo_cita,
                
                -- Datos de triaje
                t.id_triaje,
                t.clasificacion,
                t.frecuencia_cardiaca,
                t.presion_arterial,
                t.frecuencia_respiratoria,
                t.saturacion_oxigeno,
                t.observaciones AS observaciones_triaje,
                
                -- Datos de tratamiento (todos los campos que mencionaste)
                tr.id_tratamiento,
                tr.nombre AS nombre_tratamiento,
                tr.descripcion AS descripcion_tratamiento,
                tr.duracion,
                tr.fecha_inicio,
                tr.fecha_fin,
                tr.observaciones AS observaciones_tratamiento,
                
                -- Datos de diagnóstico
                d.id_diagnostico,
                d.descripcion AS descripcion_diagnostico
                
            FROM historial_clinico h
            JOIN usuario p ON h.id_paciente = p.id_usuario
            LEFT JOIN cita c ON h.id_cita = c.id_cita
            LEFT JOIN triaje t ON h.id_triaje = t.id_triaje
            LEFT JOIN tratamiento tr ON h.id_tratamiento = tr.id_tratamiento
            LEFT JOIN diagnostico d ON h.id_cita = d.id_cita
            WHERE h.id_paciente = ?
            ORDER BY h.fecha DESC";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_paciente);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}