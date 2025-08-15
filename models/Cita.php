<?php

require_once 'config/Database.php';

class Cita{

    private $conn;

    private $table = 'cita';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getCitas(){
    $query = "SELECT c.id_cita, c.fecha, c.hora, c.motivo, c.estado,
                     p.nombre AS nombre_paciente, 
                     m.nombre AS nombre_medico
              FROM cita c
              JOIN usuario p ON c.id_paciente = p.id_usuario
              JOIN usuario m ON c.id_medico = m.id_usuario";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function getCita($id){
        $query = "SELECT * FROM " . $this->table . " WHERE id_cita = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
public function getCitasFiltradas($cedula = '', $fechaInicio = '', $fechaFin = '', $especialidad = '', $doctor = '') {
    $sql = "SELECT 
                c.id_cita, 
                c.fecha, 
                c.hora, 
                c.motivo, 
                c.estado,
                p.nombre AS nombre_paciente,
                p.cedula AS cedula_paciente,
                m.nombre AS nombre_medico,
                e.nombre AS nombre_especialidad
            FROM cita c
            JOIN usuario p ON c.id_paciente = p.id_usuario
            JOIN usuario m ON c.id_medico = m.id_usuario
            LEFT JOIN medico_especialidad me ON m.id_usuario = me.id_usuario
            LEFT JOIN especialidad e ON me.id_especialidad = e.id_especialidad
            WHERE 1=1";
    
    $params = [];
    
    // Filtro por cédula
    if (!empty($cedula)) {
        $sql .= " AND p.cedula LIKE ?";
        $params[] = "%$cedula%";
    }
    
    // Filtro por rango de fechas
    if (!empty($fechaInicio) && !empty($fechaFin)) {
        $sql .= " AND DATE(c.fecha) BETWEEN ? AND ?";
        $params[] = $fechaInicio;
        $params[] = $fechaFin;
    } elseif (!empty($fechaInicio)) {
        $sql .= " AND DATE(c.fecha) >= ?";
        $params[] = $fechaInicio;
    } elseif (!empty($fechaFin)) {
        $sql .= " AND DATE(c.fecha) <= ?";
        $params[] = $fechaFin;
    }
    
    // Filtro por especialidad
    if (!empty($especialidad)) {
        $sql .= " AND e.id_especialidad = ?";
        $params[] = $especialidad;
    }
    
    // Filtro por médico
    if (!empty($doctor)) {
        $sql .= " AND m.id_usuario = ?";
        $params[] = $doctor;
    }
    
    $sql .= " ORDER BY c.fecha, c.hora";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function getAllMedicos() {
    $query = "SELECT u.id_usuario AS id_medico, u.nombre 
              FROM usuario u
              INNER JOIN perfil p ON u.id_perfil = p.id_perfil
              WHERE p.nombre = 'Medico'
              ORDER BY u.nombre";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getAllPacientes() {
    $query = "SELECT u.id_usuario AS id_paciente, u.nombre 
              FROM usuario u
              INNER JOIN perfil p ON u.id_perfil = p.id_perfil
              WHERE p.nombre = 'Paciente'
              ORDER BY u.nombre";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (id_paciente, id_medico, fecha, hora, motivo, estado, id_usuario_registra) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $data['id_paciente']);
        $stmt->bindParam(2, $data['id_medico']);
        $stmt->bindParam(3, $data['fecha']);
        $stmt->bindParam(4, $data['hora']);
        $stmt->bindParam(5, $data['motivo']);
        $stmt->bindParam(6, $data['estado']);
        $stmt->bindParam(7, $data['id_usuario_registra']);
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        } else {
            return false;
        }
    }

   public function update($id, $data) {
    $query = "UPDATE " . $this->table . " 
              SET id_paciente = ?, id_medico = ?, fecha = ?, hora = ?, motivo = ?, estado = ? 
              WHERE id_cita = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $data['id_paciente']);
    $stmt->bindParam(2, $data['id_medico']);
    $stmt->bindParam(3, $data['fecha']);
    $stmt->bindParam(4, $data['hora']);
    $stmt->bindParam(5, $data['motivo']);
    $stmt->bindParam(6, $data['estado']);
    $stmt->bindParam(7, $id);
    
    return $stmt->execute();
}

   public function delete($id) {
    try {
        $this->conn->beginTransaction();
        
        $query = "DELETE FROM " . $this->table . " WHERE id_cita = ?";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            throw new Exception('Error al preparar la consulta');
        }
        
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $result = $stmt->execute();
        
        if (!$result) {
            throw new Exception('Error al ejecutar la consulta');
        }
        
        $this->conn->commit();
        return true;
        
    } catch (Exception $e) {
        $this->conn->rollBack();
        error_log('Error al eliminar cita: ' . $e->getMessage());
        return false;
    }
}



   public function getEspecialidades() {
    $query = "SELECT * FROM especialidad ORDER BY nombre";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getMedicosPorEspecialidad($id_especialidad) {
    $query = "SELECT u.id_usuario, u.nombre 
              FROM usuario u
              INNER JOIN medico_especialidad me ON u.id_usuario = me.id_usuario
              INNER JOIN perfil p ON u.id_perfil = p.id_perfil
              WHERE me.id_especialidad = ? AND p.nombre = 'Medico' AND u.estado = 'A'
              ORDER BY u.nombre";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_especialidad);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getHorariosDisponibles($id_medico, $fecha) {
    // Validación básica
    if (empty($id_medico) || empty($fecha)) {
        return ['disponible' => false, 'mensaje' => 'Parámetros inválidos'];
    }

    // Día en inglés
    $dia_ingles = date('l', strtotime($fecha));

    // Traducción a español (para que coincida con tu base de datos)
    $traduccion = [
        'Monday' => 'Lunes',
        'Tuesday' => 'Martes',
        'Wednesday' => 'Miércoles',
        'Thursday' => 'Jueves',
        'Friday' => 'Viernes',
        'Saturday' => 'Sábado',
        'Sunday' => 'Domingo'
    ];

    $dia_espanol = $traduccion[$dia_ingles] ?? $dia_ingles;

    // Obtener disponibilidad del médico para ese día
    $query = "SELECT hora_inicio, hora_fin 
              FROM disponibilidad_medico 
              WHERE id_medico = ? AND dia_semana = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_medico);
    $stmt->bindParam(2, $dia_espanol); // Usar el día en español

    if (!$stmt->execute()) {
        return ['disponible' => false, 'mensaje' => 'Error al consultar disponibilidad'];
    }

    $disponibilidad = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$disponibilidad) {
        return ['disponible' => false, 'mensaje' => 'El médico no tiene horario para este día'];
    }

    // Obtener citas existentes
    $query = "SELECT hora FROM cita WHERE id_medico = ? AND fecha = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_medico);
    $stmt->bindParam(2, $fecha);

    if (!$stmt->execute()) {
        return ['disponible' => false, 'mensaje' => 'Error al consultar citas existentes'];
    }

    $citas_raw = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
$citas = array_map(function($h) {
    return date('H:i', strtotime($h));
}, $citas_raw);


    // Generar horarios disponibles cada 30 minutos
    $horarios = [];
    $inicio = strtotime($disponibilidad['hora_inicio']);
    $fin = strtotime($disponibilidad['hora_fin']);

    for ($time = $inicio; $time < $fin; $time += 1800) {
        $hora = date('H:i', $time);
        if (!in_array($hora, $citas)) {
            $horarios[] = $hora;
        }
    }

    return [
        'disponible' => !empty($horarios),
        'horarios' => $horarios,
        'mensaje' => empty($horarios) ? 'No hay horarios disponibles para este día' : ''
    ];
}

public function getProximosDiasDisponibles($id_medico, $fecha, $limite = 3) {
    $query = "SELECT DISTINCT dia_semana 
          FROM disponibilidad_medico 
          WHERE id_medico = ?
          ORDER BY FIELD(dia_semana, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo')
          LIMIT ?";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_medico);
    $stmt->bindParam(2, $limite, PDO::PARAM_INT);
    $stmt->execute();
    $dias = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    
    // Traducir días al español
    $traduccion = [
        'Monday' => 'Lunes',
        'Tuesday' => 'Martes',
        'Wednesday' => 'Miércoles',
        'Thursday' => 'Jueves',
        'Friday' => 'Viernes',
        'Saturday' => 'Sábado',
        'Sunday' => 'Domingo'
    ];
    
    return array_map(function($dia) use ($traduccion) {
        return $traduccion[$dia] ?? $dia;
    }, $dias);
}
public function getHorariosDisponiblesParaEditar($id_medico, $fecha, $id_cita_actual = null) {
    if (empty($id_medico) || empty($fecha)) {
        return ['disponible' => false, 'mensaje' => 'Parámetros inválidos'];
    }

    $dia_ingles = date('l', strtotime($fecha));
    $traduccion = [
        'Monday' => 'Lunes',
        'Tuesday' => 'Martes',
        'Wednesday' => 'Miércoles',
        'Thursday' => 'Jueves',
        'Friday' => 'Viernes',
        'Saturday' => 'Sábado',
        'Sunday' => 'Domingo'
    ];
    $dia_espanol = $traduccion[$dia_ingles] ?? $dia_ingles;

    // Disponibilidad del médico
    $query = "SELECT hora_inicio, hora_fin 
              FROM disponibilidad_medico 
              WHERE id_medico = ? AND dia_semana = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_medico);
    $stmt->bindParam(2, $dia_espanol);
    if (!$stmt->execute()) {
        return ['disponible' => false, 'mensaje' => 'Error al consultar disponibilidad'];
    }

    $disponibilidad = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$disponibilidad) {
        return ['disponible' => false, 'mensaje' => 'El médico no tiene horario para este día'];
    }

    // Citas en esa fecha para ese médico, excluyendo la cita actual si es edición
    $query = "SELECT hora FROM cita 
              WHERE id_medico = ? AND fecha = ?" . ($id_cita_actual ? " AND id_cita != ?" : "");
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id_medico);
    $stmt->bindParam(2, $fecha);
    if ($id_cita_actual) {
        $stmt->bindParam(3, $id_cita_actual);
    }

    if (!$stmt->execute()) {
        return ['disponible' => false, 'mensaje' => 'Error al consultar citas existentes'];
    }

    $citas_raw = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    $citas = array_map(fn($h) => date('H:i', strtotime($h)), $citas_raw);

    // Generar horarios cada 30 minutos
    $horarios = [];
    $inicio = strtotime($disponibilidad['hora_inicio']);
    $fin = strtotime($disponibilidad['hora_fin']);
    for ($time = $inicio; $time < $fin; $time += 1800) {
        $hora = date('H:i', $time);
        if (!in_array($hora, $citas)) {
            $horarios[] = $hora;
        }
    }

    return [
        'disponible' => !empty($horarios),
        'horarios' => $horarios,
        'mensaje' => empty($horarios) ? 'No hay horarios disponibles para este día' : ''
    ];
}


//Buscar paciente por cédula
public function buscarPacientePorCedula($cedula) {
    try {
        $query = "SELECT id_usuario, nombre, cedula, telefono FROM usuario 
                  WHERE cedula = ? AND id_perfil = (SELECT id_perfil FROM perfil WHERE nombre = 'Paciente')";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            throw new Exception('Error al preparar la consulta');
        }
        
        $stmt->bindParam(1, $cedula);
        
        if (!$stmt->execute()) {
            throw new Exception('Error al ejecutar la consulta');
        }
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log('Error en modelo buscarPacientePorCedula: ' . $e->getMessage());
        return false;
    }
}

//crear paciente - cita
public function crearPaciente($data) {
    try {
        $this->conn->beginTransaction();
        
        // 1. Verificar si el paciente ya existe
        $query = "SELECT id_usuario FROM usuario WHERE cedula = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$data['cedula']]);
        
        if ($stmt->fetch()) {
            throw new Exception('Ya existe un paciente con esta cédula');
        }
        
        // 2. Insertar nuevo paciente
        $query = "INSERT INTO usuario (
            cedula, nombre, correo, clave, id_perfil, estado, 
            requiere_cambio, telefono, fecha_nacimiento, genero, direccion
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $success = $stmt->execute([
            $data['cedula'],
            $data['nombre'],
            $data['correo'],
            $data['clave'],
            $data['id_perfil'],
            $data['estado'],
            $data['requiere_cambio'],
            $data['telefono'],
            $data['fecha_nacimiento'],
            $data['genero'],
            $data['direccion']
        ]);
        
        if (!$success) {
            throw new Exception('Error al ejecutar la consulta de inserción');
        }
        
        $id = $this->conn->lastInsertId();
        
        // 3. Verificar que realmente se insertó
        $query = "SELECT id_usuario FROM usuario WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        
        if (!$stmt->fetch()) {
            throw new Exception('No se pudo verificar la creación del paciente');
        }
        
        $this->conn->commit();
        return $id;
        
    } catch (Exception $e) {
        $this->conn->rollBack();
        error_log('Error en modelo crearPaciente: ' . $e->getMessage());
        throw $e; // Relanzar para que el controlador lo maneje
    }
}

    public function getDetallesCitaCompleta($idCita) {
        $query = "SELECT c.*, 
                        p.nombre AS nombre_paciente, p.correo AS correo_paciente,
                        m.nombre AS nombre_medico, e.nombre AS especialidad
                FROM cita c
                JOIN usuario p ON c.id_paciente = p.id_usuario
                JOIN usuario m ON c.id_medico = m.id_usuario
                LEFT JOIN medico_especialidad me ON m.id_usuario = me.id_usuario
                LEFT JOIN especialidad e ON me.id_especialidad = e.id_especialidad
                WHERE c.id_cita = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$idCita]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPaciente($idPaciente) {
        $query = "SELECT id_usuario, nombre, correo FROM usuario WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$idPaciente]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    //metodos para la api que busque la citase:
    public function getCitasFiltradasPorNombres($nombreEspecialidad = '', $nombreMedico = '') {
    $sql = "SELECT c.id_cita, c.fecha, c.hora, 
                   p.nombre as nombre_paciente, 
                   m.nombre as nombre_medico, 
                   e.nombre as nombre_especialidad,
                   c.motivo, c.estado
            FROM cita c
            JOIN usuario p ON c.id_paciente = p.id_usuario
            JOIN usuario m ON c.id_medico = m.id_usuario
            JOIN medico_especialidad me ON m.id_usuario = me.id_usuario
            JOIN especialidad e ON me.id_especialidad = e.id_especialidad
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($nombreEspecialidad)) {
        $sql .= " AND e.nombre LIKE ?";
        $params[] = "%$nombreEspecialidad%";
    }
    
    if (!empty($nombreMedico)) {
        $sql .= " AND m.nombre LIKE ?";
        $params[] = "%$nombreMedico%";
    }
    
    $sql .= " ORDER BY c.fecha DESC, c.hora DESC";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getCitasPorRangoFechas($fechaInicio, $fechaFin, $idMedico = null) {
    $sql = "SELECT c.id_cita, c.fecha, c.hora, 
                   p.nombre as nombre_paciente, 
                   m.nombre as nombre_medico, 
                   e.nombre as nombre_especialidad,
                   c.motivo, c.estado
            FROM cita c
            JOIN usuario p ON c.id_paciente = p.id_usuario
            JOIN usuario m ON c.id_medico = m.id_usuario
            JOIN medico_especialidad me ON m.id_usuario = me.id_usuario
            JOIN especialidad e ON me.id_especialidad = e.id_especialidad
            WHERE c.fecha BETWEEN :fechaInicio AND :fechaFin";
    
    $params = [
        ':fechaInicio' => $fechaInicio,
        ':fechaFin' => $fechaFin
    ];
    
    if ($idMedico !== null) {
        $sql .= " AND c.id_medico = :idMedico";
        $params[':idMedico'] = $idMedico;
    }
    
    $sql .= " ORDER BY c.fecha, c.hora";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


public function getCitasPorNombreMedico($nombreMedico, $fechaInicio = null, $fechaFin = null) {
    $sql = "SELECT c.id_cita, c.fecha, c.hora, 
                   p.nombre as nombre_paciente, 
                   m.nombre as nombre_medico, 
                   e.nombre as nombre_especialidad,
                   c.motivo, c.estado
            FROM cita c
            JOIN usuario p ON c.id_paciente = p.id_usuario
            JOIN usuario m ON c.id_medico = m.id_usuario
            JOIN medico_especialidad me ON m.id_usuario = me.id_usuario
            JOIN especialidad e ON me.id_especialidad = e.id_especialidad
            WHERE m.nombre LIKE :nombreMedico
            AND m.id_perfil = 7"; // 7 = perfil médico
    
    $params = [':nombreMedico' => '%' . $nombreMedico . '%'];
    
    if ($fechaInicio && $fechaFin) {
        $sql .= " AND c.fecha BETWEEN :fechaInicio AND :fechaFin";
        $params[':fechaInicio'] = $fechaInicio;
        $params[':fechaFin'] = $fechaFin;
    }
    
    $sql .= " ORDER BY c.fecha, c.hora";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getCitasPorIdMedico($idMedico, $fechaInicio = null, $fechaFin = null) {
    $sql = "SELECT c.id_cita, c.fecha, c.hora, 
                   p.nombre as nombre_paciente, 
                   m.nombre as nombre_medico, 
                   e.nombre as nombre_especialidad,
                   c.motivo, c.estado
            FROM cita c
            JOIN usuario p ON c.id_paciente = p.id_usuario
            JOIN usuario m ON c.id_medico = m.id_usuario
            JOIN medico_especialidad me ON m.id_usuario = me.id_usuario
            JOIN especialidad e ON me.id_especialidad = e.id_especialidad
            WHERE c.id_medico = :idMedico";
    
    $params = [':idMedico' => $idMedico];
    
    if ($fechaInicio && $fechaFin) {
        $sql .= " AND c.fecha BETWEEN :fechaInicio AND :fechaFin";
        $params[':fechaInicio'] = $fechaInicio;
        $params[':fechaFin'] = $fechaFin;
    }
    
    $sql .= " ORDER BY c.fecha, c.hora";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getCitasFiltradasPorIds($idEspecialidad = null, $idMedico = null) {
    $sql = "SELECT c.id_cita, c.fecha, c.hora, 
                   p.nombre as nombre_paciente, 
                   m.nombre as nombre_medico, 
                   e.nombre as nombre_especialidad,
                   c.motivo, c.estado
            FROM cita c
            JOIN usuario p ON c.id_paciente = p.id_usuario
            JOIN usuario m ON c.id_medico = m.id_usuario
            JOIN medico_especialidad me ON m.id_usuario = me.id_usuario
            JOIN especialidad e ON me.id_especialidad = e.id_especialidad
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($idEspecialidad)) {
        $sql .= " AND e.id_especialidad = :idEspecialidad";
        $params[':idEspecialidad'] = $idEspecialidad;
    }
    
    if (!empty($idMedico)) {
        $sql .= " AND c.id_medico = :idMedico";
        $params[':idMedico'] = $idMedico;
    }
    
    $sql .= " ORDER BY c.fecha DESC, c.hora DESC";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




}

?>