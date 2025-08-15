<?php 

require_once 'config/Database.php';

class Usuario{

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

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getUsuarios() {
    $query = "
        SELECT 
            u.id_usuario,
            u.nombre,
            u.correo,
            u.estado,
            u.fecha_nacimiento,
            u.genero,
            u.telefono,
            u.direccion,
            u.cedula,
            p.nombre np
        FROM " . $this->tableusu . " u
        JOIN perfil p ON u.id_perfil = p.id_perfil
    ";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function getUsuario($id){
        $query = "SELECT * FROM " . $this->tableusu . " WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPerfil() {
        $query = "SELECT * FROM " . $this->tableperf;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // <-- cambia fetch() por fetchAll()
    }



    public function create($data) {
        try {
            $query = "INSERT INTO " . $this->tableusu . " 
                    (nombre, correo, clave, id_perfil, estado, requiere_cambio, fecha_nacimiento, genero, telefono, direccion, cedula) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(1, $data['nombre']);
            $stmt->bindParam(2, $data['correo']);
            $stmt->bindParam(3, $data['clave']); // La contraseña ya viene hasheada
            $stmt->bindParam(4, $data['id_perfil']);
            $stmt->bindParam(5, $data['estado']);
            $stmt->bindParam(6, $data['requiere_cambio']);
            $stmt->bindParam(7, $data['fecha_nacimiento']);
            $stmt->bindParam(8, $data['genero']);
            $stmt->bindParam(9, $data['telefono']);
            $stmt->bindParam(10, $data['direccion']);
            $stmt->bindParam(11, $data['cedula']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al crear usuario: " . $e->getMessage());
            return false;
        }
    }

    public function update($id,$data) {
        $query = "UPDATE " . $this->tableusu . " SET nombre = ?, correo = ?, clave = ?, id_perfil = ?, estado = ?, requiere_cambio = ?, fecha_nacimiento = ?, genero = ?, telefono = ?, direccion = ?, cedula = ? WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $data['nombre']);
        $stmt->bindParam(2, $data['correo']);
        $stmt->bindParam(3, $data['clave']);
        $stmt->bindParam(4, $data['id_perfil']);
        $stmt->bindParam(5, $data['estado']);
        $stmt->bindParam(6, $data['requiere_cambio']);
        $stmt->bindParam(7, $data['fecha_nacimiento']);
        $stmt->bindParam(8, $data['genero']);
        $stmt->bindParam(9, $data['telefono']);
        $stmt->bindParam(10, $data['direccion']);
        $stmt->bindParam(11, $data['cedula']);
        $stmt->bindParam(12, $id);
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->tableusu . " WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function buscarPorCorreo($correo) {
        $query = "SELECT * FROM " . $this->tableusu . " WHERE correo = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $correo);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarPasswordTemporal($id_usuario, $password) {
        $query = "UPDATE " . $this->tableusu . " 
                SET clave = ?, requiere_cambio = 1 
                WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $password); // Guarda en texto plano
        $stmt->bindParam(2, $id_usuario);
        return $stmt->execute();
    }

    public function actualizarPasswordDefinitiva($id_usuario, $password) {
        $query = "UPDATE " . $this->tableusu . " 
                SET clave = ?, requiere_cambio = 0 
                WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $password); // Guarda en texto plano
        $stmt->bindParam(2, $id_usuario);
        return $stmt->execute();
    }

    public function getEspecialidades() {
        $query = "SELECT * FROM especialidad";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getUltimoUsuarioId() {
        return $this->conn->lastInsertId();
    }

    public function getEspecialidadesMedico($id) {
        $sql = "SELECT me.id_especialidad, e.nombre 
                FROM medico_especialidad me 
                JOIN especialidad e USING(id_especialidad)
                WHERE me.id_usuario = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDisponibilidadMedico($id) {
        $sql = "SELECT id_disponibilidad, dia_semana, hora_inicio, hora_fin, id_medico 
                FROM disponibilidad_medico WHERE id_medico = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Elimina toda la disponibilidad de un médico.
     */
    public function eliminarDisponibilidadMedico($id_medico) {
        $sql = "DELETE FROM disponibilidad_medico WHERE id_medico = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id_medico]);
    }

    /**
     * Elimina todas las especialidades asociadas a un médico.
     */
    public function eliminarEspecialidadesMedico($id_medico) {
        $sql = "DELETE FROM medico_especialidad WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id_medico]);
    }

    /**
     * Elimina la relación entre un médico y una especialidad concreta.
     */
    public function eliminarRelacionMedicoEspecialidad($id_medico, $id_especialidad) {
        $sql = "DELETE FROM medico_especialidad WHERE id_usuario = ? AND id_especialidad = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id_medico, $id_especialidad]);
    }

    public function insertarEspecialidadMedico($id_usuario, $id_especialidad) {
        $query = "INSERT INTO medico_especialidad (id_usuario, id_especialidad) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id_usuario, $id_especialidad]);
    }

    public function insertarDisponibilidadMedico($data) {
        $query = "INSERT INTO disponibilidad_medico (id_medico,id_especialidad, dia_semana, hora_inicio, hora_fin) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            $data['id_medico'],
            $data['id_especialidad'],
            $data['dia_semana'],
            $data['hora_inicio'],
            $data['hora_fin']
        ]);
    }

    /*
    Actualizar disponibilidad medicos
    */
    public function actualizarDisponibilidadMedico($id_disponibilidad, $datos) {
        $query = "UPDATE disponibilidad_medico 
                SET id_medico = ?, id_especialidad = ?, dia_semana = ?, hora_inicio = ?, hora_fin = ? 
                WHERE id_disponibilidad = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $datos['id_medico'],
            $datos['id_especialidad'],
            $datos['dia_semana'],
            $datos['hora_inicio'],
            $datos['hora_fin'],
            $id_disponibilidad
        ]);
    }


    public function buscarEspecialidadPorNombre($nombre) {
        $query = "SELECT * FROM especialidad WHERE LOWER(nombre) = LOWER(?) LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nombre]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crearEspecialidad($nombre) {
        $query = "INSERT INTO especialidad (nombre) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$nombre])) {
            return $this->conn->lastInsertId();
        }
        return null;
    }

    // obtener pacientes por perfil
    public function getPacientes() {
        $query = "SELECT id_usuario, nombre FROM usuario WHERE id_perfil = 8"; 
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



}

?>