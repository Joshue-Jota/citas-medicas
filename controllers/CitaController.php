<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once 'models/Cita.php';
class CitaController {

    private $model;

    public function __construct() {
        $this->model = new Cita();
    }

    public function index() {
    $citas = $this->model->getCitas();
    $medicos = $this->model->getAllMedicos();
    $especialidades = $this->model->getEspecialidades();
    $pacientes = $this->model->getAllPacientes(); // Nueva línea  
    require_once 'views/citas/Inicio.php';
    }

    public function crearcita() {
        header('Content-Type: application/json');
        
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método no permitido', 405);
            }

            $data = [
                'id_paciente' => $_POST['id_paciente'] ?? null,
                'id_medico' => $_POST['id_medico'] ?? null,
                'fecha' => $_POST['fecha'] ?? null,
                'hora' => $_POST['hora'] ?? null,
                'motivo' => $_POST['motivo'] ?? '',
                'estado' => $_POST['estado'] ?? 'Programada',
                'id_usuario_registra' => $_SESSION['usuario']['id_usuario'] ?? 1
            ];

            // Validación adicional
            foreach ($data as $key => $value) {
                if (in_array($key, ['id_paciente', 'id_medico']) && empty($value)) {
                    throw new Exception("El campo $key es requerido");
                }
            }

            $id = $this->model->create($data);
            
            if ($id) {
                // Enviar notificación de creación
                $this->enviarNotificacionCita('creacion', $id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Cita creada exitosamente',
                    'id_cita' => $id
                ]);
            } else {
                throw new Exception('Error al crear la cita');
            }
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }



  public function getMedicosJson() {
    // Establecer cabeceras primero
    header('Content-Type: application/json');
    
    try {
        if (!isset($_GET['id_especialidad']) || empty($_GET['id_especialidad'])) {
            throw new Exception('ID de especialidad no proporcionado o inválido');
        }
        
        $id_especialidad = filter_var($_GET['id_especialidad'], FILTER_VALIDATE_INT);
        if ($id_especialidad === false) {
            throw new Exception('ID de especialidad debe ser un número entero');
        }
        
        $medicos = $this->model->getMedicosPorEspecialidad($id_especialidad);
        
        if (empty($medicos)) {
            echo json_encode(['success' => true, 'medicos' => [], 'message' => 'No hay médicos para esta especialidad']);
        } else {
            echo json_encode(['success' => true, 'medicos' => $medicos]);
        }
    } catch (Exception $e) {
        // Registrar el error en el log del servidor
        error_log('Error en getMedicosJson: ' . $e->getMessage());
        // Enviar respuesta de error
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener médicos: ' . $e->getMessage()
        ]);
    }
    exit; // Asegúrate de terminar la ejecución
}

public function getHorariosJson() {
    // Establece las cabeceras primero
    header('Content-Type: application/json');
    
    try {
        // Validaciones
        if (!isset($_GET['id_medico']) || !isset($_GET['fecha'])) {
            throw new Exception('Parámetros requeridos: id_medico y fecha');
        }

        $id_medico = (int)$_GET['id_medico'];
        $fecha = $_GET['fecha'];

        // Validar formato de fecha
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            throw new Exception('Formato de fecha inválido. Use YYYY-MM-DD');
        }

        // Obtener datos
        $resultado = $this->model->getHorariosDisponibles($id_medico, $fecha);

        // Respuesta estructurada
        $response = [
            'success' => $resultado['disponible'] ?? false,
            'horarios' => $resultado['horarios'] ?? [],
            'message' => $resultado['mensaje'] ?? ''
        ];

        echo json_encode($response);

    } catch (Exception $e) {
        // Error estructurado
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage(),
            'horarios' => []
        ]);
    }
    
    // Asegura que no se envíe nada después
    exit;
}
// En tu controlador PHP
public function getCitasJson() {
    // Obtener parámetros de filtro
    $cedula = $_GET['cedula'] ?? '';
    $fechaInicio = $_GET['fecha_inicio'] ?? '';
    $fechaFin = $_GET['fecha_fin'] ?? '';
    $especialidad = $_GET['especialidad'] ?? '';
    $doctor = $_GET['doctor'] ?? '';
    
    // Obtener citas con filtros
    $citas = $this->model->getCitasFiltradas($cedula, $fechaInicio, $fechaFin, $especialidad, $doctor);
    
    $formattedCitas = [];
    foreach ($citas as $cita) {
        $formattedCitas[] = [
            'id_cita' => $cita['id_cita'],
            'fecha' => $cita['fecha'],
            'hora' => $cita['hora'],
            'nombre_paciente' => $cita['nombre_paciente'] ?? 'Desconocido',
            'cedula_paciente' => $cita['cedula_paciente'] ?? '',
            'nombre_medico' => $cita['nombre_medico'] ?? 'Desconocido',
            'nombre_especialidad' => $cita['nombre_especialidad'] ?? '',
            'motivo' => $cita['motivo'] ?? '',
            'estado' => $cita['estado'] ?? 'Programada'
        ];
    }
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'citas' => $formattedCitas
    ]);
    exit;
}

public function getAllMedicosJson() {
    header('Content-Type: application/json');
    try {
        $medicos = $this->model->getAllMedicos();
        echo json_encode([
            'success' => true,
            'medicos' => $medicos
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener médicos'
        ]);
    }
    exit;
}

//editar
public function actualizarCita() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id_cita'] ?? null;
        
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID de cita no proporcionado']);
            exit;
        }

        $data = [
            'id_paciente' => $_POST['id_paciente'] ?? null,
            'id_medico' => $_POST['id_medico'] ?? null,
            'fecha' => $_POST['fecha'] ?? null,
            'hora' => $_POST['hora'] ?? null,
            'motivo' => $_POST['motivo'] ?? '',
            'estado' => $_POST['estado'] ?? 'Programada'
        ];

        $result = $this->model->update($id, $data);

        if ($result  !== false) {
             // Redirigir a la lista de citas (o a donde quieras)
            header('Location: index.php?accion=citas');
            exit;
        } else {
            // Podrías redirigir con error también
            header('Location: index.php?accion=citas&error=1');
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    }
    exit;
}



//eliminar
public function eliminarCita() {
    // Establecer cabeceras primero
    header('Content-Type: application/json');
    
    try {
        // Verificar método HTTP
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new Exception('Método no permitido', 405);
        }

        // Obtener y validar ID
        $id = $_POST['id_cita'] ?? null;
        if (!$id || !is_numeric($id)) {
            throw new Exception('ID de cita no válido', 400);
        }

        // Eliminar la cita
        $result = $this->model->delete($id);
        
        if (!$result) {
            throw new Exception('No se pudo eliminar la cita', 500);
        }

        // Respuesta de éxito
        echo json_encode([
            'success' => true,
            'message' => 'Cita eliminada correctamente'
        ]);
        
    } catch (Exception $e) {
        // Registrar error en el log
        error_log('Error en eliminarCita: ' . $e->getMessage());
        
        // Respuesta de error
        http_response_code($e->getCode() ?: 500);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
    
    exit;
}
//Crear paciente - cita
public function crearPaciente() {
    // Limpiar buffer de salida para evitar respuestas corruptas
    if (ob_get_length()) ob_clean();
    
    // Forzar cabeceras JSON primero
    header('Content-Type: application/json');
    
    try {
        // Depuración: Registrar que llegó la solicitud
        error_log('Solicitud crearPaciente recibida');
        
        // Obtener datos JSON del cuerpo
        $json = file_get_contents('php://input');
        error_log('Datos recibidos: ' . $json);
        
        $data = json_decode($json, true);
        
        if (!$data) {
            throw new Exception('Datos JSON no válidos');
        }
        
        // Validación de campos obligatorios
        if (empty($data['cedula'])) {
            throw new Exception('La cédula es obligatoria');
        }
        if (empty($data['nombre'])) {
            throw new Exception('El nombre es obligatorio');
        }
        
        // Datos completos para la tabla
        $pacienteData = [
            'cedula' => $data['cedula'],
            'nombre' => $data['nombre'],
            'correo' => $data['correo'] ?? ($data['cedula'] . '@temp.com'),
            'clave' => password_hash($data['clave'] ?? 'Temp1234', PASSWORD_DEFAULT),
            'id_perfil' => 5,
            'estado' => 'A',
            'requiere_cambio' => 1,
            'telefono' => $data['telefono'] ?? '',
            'fecha_nacimiento' => $data['fecha_nacimiento'] ?? '2000-01-01',
            'genero' => $data['genero'] ?? 'O',
            'direccion' => $data['direccion'] ?? ''
        ];
        
        // Depuración: Registrar datos que se intentarán guardar
        error_log('Intentando crear paciente: ' . print_r($pacienteData, true));
        
        $id = $this->model->crearPaciente($pacienteData);
        
        if (!$id) {
            throw new Exception('No se pudo crear el paciente en la base de datos');
        }
        
        // Respuesta de éxito
        $response = [
            'success' => true,
            'message' => 'Paciente creado exitosamente',
            'paciente' => [
                'id_usuario' => $id,
                'nombre' => $pacienteData['nombre'],
                'cedula' => $pacienteData['cedula']
            ]
        ];
        
        error_log('Respuesta exitosa: ' . print_r($response, true));
        echo json_encode($response);
        
    } catch (Exception $e) {
        // Respuesta de error
        $response = [
            'success' => false,
            'message' => $e->getMessage()
        ];
        
        http_response_code(400);
        error_log('Error al crear paciente: ' . $e->getMessage());
        echo json_encode($response);
    }
    
    // Asegurar que no se envía nada más después
    exit;
}

// Buscar paciente por cédula - cita
public function buscarPacientePorCedula() {
    // Código de diagnóstico temporal
    // echo "Llegó al método. Cédula recibida: " . $_GET['cedula'];
    // exit;

    header('Content-Type: application/json');

    try {
        if (!isset($_GET['cedula']) || empty($_GET['cedula'])) {
            throw new Exception('Cédula no proporcionada');
        }

        $cedula = $_GET['cedula'];
        $paciente = $this->model->buscarPacientePorCedula($cedula);

        if ($paciente) {
            echo json_encode(['success' => true, 'paciente' => $paciente]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

    exit;
}

//Enviar correos
private function enviarNotificacionCita($accion, $idCita) {
    try {
        // Obtener detalles completos de la cita
        $cita = $this->model->getDetallesCitaCompleta($idCita);
        if (!$cita) {
            throw new Exception("No se encontraron detalles de la cita");
        }

        // Obtener información del paciente
        $paciente = $this->model->getPaciente($cita['id_paciente']);
        if (!$paciente) {
            throw new Exception("No se encontró información del paciente");
        }

        $mail = new PHPMailer(true);
        
        // Configuración SMTP (usa tu configuración actual)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'infoapp027@gmail.com';
        $mail->Password   = 'prij vhyw cdgy uymf';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remitente y destinatario
        $mail->setFrom('infoapp027@gmail.com', 'Sistema de Citas Médicas');
        $mail->addAddress($paciente['correo'], $paciente['nombre']);

        // Configurar asunto según la acción
        $asuntos = [
            'creacion' => 'Confirmación de Cita Médica',
            'modificacion' => 'Modificación de Cita Médica',
            'cancelacion' => 'Cancelación de Cita Médica',
            'cambio_estado' => 'Cambio de Estado de Cita'
        ];
        $mail->Subject = $asuntos[$accion] ?? 'Notificación de Cita Médica';

        // Configurar cuerpo del mensaje
        $mail->isHTML(true);
        $mail->Body = $this->crearCuerpoCorreoCita($accion, $cita, $paciente);
        
        return $mail->send();
    } catch (Exception $e) {
        error_log("Error al enviar notificación de cita: " . $e->getMessage());
        return false;
    }
}

private function crearCuerpoCorreoCita($accion, $cita, $paciente) {
    $mensajes = [
        'creacion' => "Su cita médica ha sido programada exitosamente.",
        'modificacion' => "Se han modificado los detalles de su cita médica.",
        'cancelacion' => "Su cita médica ha sido cancelada.",
        'cambio_estado' => "El estado de su cita médica ha cambiado."
    ];
    
    $estados = [
        'Programada' => 'Está programada',
        'Confirmada' => 'Ha sido confirmada',
        'Cancelada' => 'Ha sido cancelada',
        'Completada' => 'Ha sido completada'
    ];
    
    $estadoActual = $estados[$cita['estado']] ?? $cita['estado'];

    return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4361ee; color: white; padding: 10px; text-align: center; }
                .content { padding: 20px; }
                .footer { margin-top: 20px; font-size: 12px; color: #666; }
                .info { margin: 10px 0; padding: 10px; background-color: #f8f9fa; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Notificación de Cita Médica</h2>
                </div>
                <div class='content'>
                    <p>Estimado/a {$paciente['nombre']},</p>
                    
                    <div class='info'>
                        <p>{$mensajes[$accion]}</p>
                    </div>
                    
                    <h3>Detalles de la cita:</h3>
                    <ul>
                        <li><strong>Médico:</strong> {$cita['nombre_medico']}</li>
                        <li><strong>Fecha:</strong> {$cita['fecha']}</li>
                        <li><strong>Hora:</strong> {$cita['hora']}</li>
                        <li><strong>Estado actual:</strong> {$estadoActual}</li>
                        <li><strong>Motivo:</strong> {$cita['motivo']}</li>
                    </ul>
                    
                    <p>Por favor, póngase en contacto con nosotros si tiene alguna pregunta.</p>
                </div>
                <div class='footer'>
                    Este es un mensaje automático, por favor no responda a este correo.
                </div>
            </div>
        </body>
        </html>
    ";
}





}

?>