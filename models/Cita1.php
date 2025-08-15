<?php
require_once 'config/Database.php';

class Cita1 {
    private $conn;
    private $table = 'cita';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT c.*, 
                         p.nombre AS nombre_paciente, 
                         m.nombre AS nombre_medico
                  FROM {$this->table} c
                  LEFT JOIN usuario p ON c.id_paciente = p.id_usuario
                  LEFT JOIN usuario m ON c.id_medico = m.id_usuario
                  ORDER BY c.fecha DESC, c.hora DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function finalizar($id_cita) {
        $query = "UPDATE {$this->table} SET estado = 'Finalizado' WHERE id_cita = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id_cita);
        return $stmt->execute();
    }

   public function getByPerfil($id_perfil, $id_usuario, $filtroPaciente = '', $filtroFechaInicio = '', $filtroFechaFin = '', $filtroEstado = '') {
    $baseQuery = "SELECT c.*, 
                        p.nombre AS nombre_paciente, 
                        p.cedula AS cedula_paciente,
                        m.nombre AS nombre_medico
                FROM {$this->table} c
                LEFT JOIN usuario p ON c.id_paciente = p.id_usuario
                LEFT JOIN usuario m ON c.id_medico = m.id_usuario";

    $whereConditions = [];
    $params = [];

    // Filtro por perfil
    if ($id_perfil == 3) { // Médico
        $whereConditions[] = "c.id_medico = ?";
        $params[] = $id_usuario;
    } elseif ($id_perfil == 4) { // Paciente
        $whereConditions[] = "c.id_paciente = ?";
        $params[] = $id_usuario;
    }

    // Filtro por paciente (nombre o cédula)
    if (!empty($filtroPaciente)) {
        $whereConditions[] = "(p.nombre LIKE ? OR p.cedula LIKE ?)";
        $params[] = "%$filtroPaciente%";
        $params[] = "%$filtroPaciente%";
    }

    // Filtro por rango de fechas
    if (!empty($filtroFechaInicio) && !empty($filtroFechaFin)) {
        $whereConditions[] = "c.fecha BETWEEN ? AND ?";
        $params[] = $filtroFechaInicio;
        $params[] = $filtroFechaFin;
    } elseif (!empty($filtroFechaInicio)) {
        $whereConditions[] = "c.fecha >= ?";
        $params[] = $filtroFechaInicio;
    } elseif (!empty($filtroFechaFin)) {
        $whereConditions[] = "c.fecha <= ?";
        $params[] = $filtroFechaFin;
    }

    // Filtro por estado
    if (!empty($filtroEstado)) {
        $whereConditions[] = "c.estado = ?";
        $params[] = $filtroEstado;
    }

    // Construir la consulta final
    if (!empty($whereConditions)) {
        $baseQuery .= " WHERE " . implode(" AND ", $whereConditions);
    }

    $baseQuery .= " ORDER BY c.fecha DESC, c.hora DESC";

    $stmt = $this->conn->prepare($baseQuery);
    
    // Vincular parámetros
    foreach ($params as $index => $value) {
        $stmt->bindValue($index + 1, $value);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // En models/Cita1.php
public function getDatosParaHistorial($id_cita) {
    // Primero obtener datos básicos de la cita incluyendo el ID del paciente
    $queryCita = "SELECT id_cita, id_paciente, id_medico, fecha 
                 FROM {$this->table} WHERE id_cita = ?";
    $stmt = $this->conn->prepare($queryCita);
    $stmt->bindParam(1, $id_cita);
    $stmt->execute();
    $datos = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$datos) return null;
    
    // Obtener el ÚLTIMO triaje del paciente (ordenado por fecha descendente)
    $queryTriaje = "SELECT id_triaje FROM triaje 
                   WHERE id_paciente = ? 
                   ORDER BY fecha DESC 
                   LIMIT 1";
    $stmt = $this->conn->prepare($queryTriaje);
    $stmt->bindParam(1, $datos['id_paciente']);
    $stmt->execute();
    $triaje = $stmt->fetch(PDO::FETCH_ASSOC);
    $datos['id_triaje'] = $triaje ? $triaje['id_triaje'] : null;
    
    // Obtener ID de tratamiento relacionado con la cita (si es necesario)
    $queryTratamiento = "SELECT id_tratamiento FROM tratamiento WHERE id_cita = ?";
    $stmt = $this->conn->prepare($queryTratamiento);
    $stmt->bindParam(1, $id_cita);
    $stmt->execute();
    $tratamiento = $stmt->fetch(PDO::FETCH_ASSOC);
    $datos['id_tratamiento'] = $tratamiento ? $tratamiento['id_tratamiento'] : null;
    
    // Obtener diagnóstico relacionado con la cita
    $queryDiagnostico = "SELECT id_diagnostico, descripcion FROM diagnostico WHERE id_cita = ?";
    $stmt = $this->conn->prepare($queryDiagnostico);
    $stmt->bindParam(1, $id_cita);
    $stmt->execute();
    $diagnostico = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($diagnostico) {
        $datos['id_diagnostico'] = $diagnostico['id_diagnostico'];
        $datos['diagnostico_desc'] = $diagnostico['descripcion'];
    }
    
    return $datos;
}

public function crearHistorial($datos) {
    // Validar datos requeridos
    if (empty($datos['id_paciente']) || empty($datos['descripcion'])) {
        throw new Exception("Datos incompletos para crear el historial");
    }
    
    $query = "INSERT INTO historial_clinico 
              (id_paciente, id_triaje, id_tratamiento, id_cita, descripcion, fecha) 
              VALUES (:id_paciente, :id_triaje, :id_tratamiento, :id_cita, :descripcion, NOW())";
              
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id_paciente', $datos['id_paciente']);
    $stmt->bindParam(':id_triaje', $datos['id_triaje']);
    $stmt->bindParam(':id_tratamiento', $datos['id_tratamiento']);
    $stmt->bindParam(':id_cita', $datos['id_cita']);
    $stmt->bindParam(':descripcion', $datos['descripcion']);
    
    if (!$stmt->execute()) {
        throw new Exception("Error al crear el historial clínico");
    }
    
    return true;
}

public function getCitaCompleta($id_cita) {
    // Consulta para obtener datos básicos de la cita
    $query = "SELECT c.*, 
                     p.nombre AS nombre_paciente, 
                     p.cedula AS cedula_paciente,
                     m.nombre AS nombre_medico
              FROM {$this->table} c
              LEFT JOIN usuario p ON c.id_paciente = p.id_usuario
              LEFT JOIN usuario m ON c.id_medico = m.id_usuario
              WHERE c.id_cita = ?";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_cita);
    $stmt->execute();
    $cita = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cita) {
        return null;
    }
    
    // Obtener diagnóstico si existe
    $queryDiagnostico = "SELECT id_diagnostico, descripcion AS descripcion_diagnostico 
                        FROM diagnostico 
                        WHERE id_cita = ?";
    $stmt = $this->conn->prepare($queryDiagnostico);
    $stmt->bindParam(1, $id_cita);
    $stmt->execute();
    $diagnostico = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($diagnostico) {
        $cita = array_merge($cita, $diagnostico);
    }
    
    // Obtener tratamiento si existe
    $queryTratamiento = "SELECT id_tratamiento, nombre AS nombre_tratamiento, 
                        descripcion AS descripcion_tratamiento
                        FROM tratamiento 
                        WHERE id_cita = ?";
    $stmt = $this->conn->prepare($queryTratamiento);
    $stmt->bindParam(1, $id_cita);
    $stmt->execute();
    $tratamiento = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($tratamiento) {
        $cita = array_merge($cita, $tratamiento);
    }
    
    return $cita;
}
}
