<?php
require_once __DIR__ . '/../models/Cita.php';
require_once __DIR__ . '/../config/Database.php';

class WSCita {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function jsonResponse($response, $data, $status = 200) {
        $payload = json_encode($data);
        $response->getBody()->write($payload);
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status); 
    }

 public function consultarCitas($request, $response) {
    try {
        $params = (array)$request->getParsedBody();
        $idEspecialidad = $params['id_especialidad'] ?? null;
        $idMedico = $params['id_medico'] ?? null;
        
        // Validaciones
        if (empty($idEspecialidad) && empty($idMedico)) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Debe proporcionar al menos un criterio de búsqueda',
                'suggestion' => 'Proporcione al menos uno de estos parámetros:',
                'valid_parameters' => [
                    'id_especialidad' => 'ID numérico de la especialidad',
                    'id_medico' => 'ID numérico del médico'
                ]
            ], 400);
        }

        // Validar que los IDs sean numéricos si están presentes
        if (!empty($idEspecialidad) && !is_numeric($idEspecialidad)) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'ID de especialidad inválido',
                'details' => 'El ID debe ser un valor numérico',
                'received' => $idEspecialidad
            ], 400);
        }

        if (!empty($idMedico) && !is_numeric($idMedico)) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'ID de médico inválido',
                'details' => 'El ID debe ser un valor numérico',
                'received' => $idMedico
            ], 400);
        }

        $modelo = new Cita();
        $citas = $modelo->getCitasFiltradasPorIds($idEspecialidad, $idMedico);
        
        if (empty($citas)) {
            return $this->jsonResponse($response, [
                'success' => true,
                'count' => 0,
                'message' => 'No se encontraron citas con los criterios proporcionados',
                'search_parameters' => [
                    'id_especialidad' => $idEspecialidad ?: 'No aplicado',
                    'id_medico' => $idMedico ?: 'No aplicado'
                ]
            ]);
        }

        // Formatear la respuesta exitosa
        $resultado = array_map(function($cita) {
            return [
                'id_cita' => $cita['id_cita'],
                'fecha' => $cita['fecha'],
                'hora' => $cita['hora'],
                'paciente' => $cita['nombre_paciente'],
                'medico' => $cita['nombre_medico'],
                'especialidad' => $cita['nombre_especialidad'],
                'motivo' => $cita['motivo'],
                'estado' => $cita['estado']
            ];
        }, $citas);

        return $this->jsonResponse($response, [
            'success' => true,
            'count' => count($resultado),
            'message' => 'Citas encontradas exitosamente',
            'citas' => $resultado
        ]);

    } catch(Exception $e) {
        error_log("Error en consulta de citas: " . $e->getMessage());
        
        return $this->jsonResponse($response, [
            'success' => false,
            'message' => 'Error interno del servidor al procesar la solicitud',
            'error_details' => $e->getMessage(),
            'timestamp' => date('c')
        ], 500);
    }
}

    // Método para obtener especialidades con manejo de errores mejorado
    public function getEspecialidades($request, $response) {
        try {
            $modelo = new Cita();
            $especialidades = $modelo->getEspecialidades();
            
            if (empty($especialidades)) {
                return $this->jsonResponse($response, [
                    'success' => true,
                    'message' => 'No hay especialidades registradas en el sistema',
                    'suggestion' => 'Contacte al administrador para registrar especialidades médicas'
                ]);
            }
            
            return $this->jsonResponse($response, [
                'success' => true,
                'message' => 'Listado de especialidades obtenido correctamente',
                'count' => count($especialidades),
                'especialidades' => $especialidades
            ]);
            
        } catch(PDOException $e) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Error de base de datos al obtener especialidades',
                'database_error' => [
                    'code' => $e->getCode(),
                    'message' => $e->getMessage()
                ]
            ], 500);
        } catch(Exception $e) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Error inesperado al obtener especialidades',
                'error_details' => $e->getMessage()
            ], 500);
        }
    }

    // Método para obtener médicos por especialidad con manejo de errores mejorado
    public function getMedicosPorEspecialidad($request, $response) {
        try {
            $params = $request->getQueryParams();
            $id_especialidad = $params['id_especialidad'] ?? null;
            
            // Validaciones detalladas
            if (empty($id_especialidad)) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'Parámetro requerido faltante',
                    'details' => 'El parámetro "id_especialidad" es obligatorio',
                    'example_request' => '/api/citas/medicos?id_especialidad=2'
                ], 400);
            }

            if (!is_numeric($id_especialidad)) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'Formato de parámetro inválido',
                    'details' => 'El ID de especialidad debe ser un valor numérico',
                    'received_value' => $id_especialidad
                ], 400);
            }

            $modelo = new Cita();
            $medicos = $modelo->getMedicosPorEspecialidad($id_especialidad);
            
            if (empty($medicos)) {
                return $this->jsonResponse($response, [
                    'success' => true,
                    'message' => 'No se encontraron médicos para la especialidad solicitada',
                    'suggestion' => [
                        '1' => 'Verifique que el ID de especialidad es correcto',
                        '2' => 'Consulte la lista de especialidades disponibles en /api/citas/especialidades'
                    ],
                    'requested_specialty_id' => $id_especialidad
                ]);
            }
            
            return $this->jsonResponse($response, [
                'success' => true,
                'message' => 'Médicos obtenidos exitosamente',
                'count' => count($medicos),
                'medicos' => $medicos,
                'specialty_id' => $id_especialidad
            ]);
            
        } catch(PDOException $e) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Error al consultar la base de datos',
                'database_error' => [
                    'code' => $e->getCode(),
                    'message' => 'Error en la consulta SQL: ' . $e->getMessage()
                ]
            ], 500);
        } catch(Exception $e) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Error inesperado en el servidor',
                'error_details' => $e->getMessage(),
                'support_contact' => 'soporte@clinica.com'
            ], 500);
        }
    }

public function consultarCitasPorRangoFechas($request, $response) {
    try {
        $params = (array)$request->getParsedBody();
        
        // Validar parámetros requeridos
        if (empty($params['fecha_inicio']) || empty($params['fecha_fin'])) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Parámetros faltantes',
                'details' => 'Debe proporcionar fecha_inicio y fecha_fin',
                'example_request' => [
                    'fecha_inicio' => 'YYYY-MM-DD',
                    'fecha_fin' => 'YYYY-MM-DD',
                    'id_medico' => 'Opcional - ID numérico del médico'
                ]
            ], 400);
        }

        // Validar formato de fechas
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $params['fecha_inicio']) || 
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $params['fecha_fin'])) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Formato de fecha inválido',
                'details' => 'El formato debe ser YYYY-MM-DD',
                'received' => [
                    'fecha_inicio' => $params['fecha_inicio'] ?? 'No proporcionada',
                    'fecha_fin' => $params['fecha_fin'] ?? 'No proporcionada'
                ]
            ], 400);
        }

        // Validar que fecha_inicio sea menor o igual a fecha_fin
        if ($params['fecha_inicio'] > $params['fecha_fin']) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Rango de fechas inválido',
                'details' => 'La fecha de inicio debe ser menor o igual a la fecha fin',
                'received' => [
                    'fecha_inicio' => $params['fecha_inicio'],
                    'fecha_fin' => $params['fecha_fin']
                ]
            ], 400);
        }

        $idMedico = isset($params['id_medico']) ? (int)$params['id_medico'] : null;
        
        $modelo = new Cita();
        $citas = $modelo->getCitasPorRangoFechas(
            $params['fecha_inicio'],
            $params['fecha_fin'],
            $idMedico
        );
        
        if (empty($citas)) {
            return $this->jsonResponse($response, [
                'success' => true,
                'count' => 0,
                'message' => 'No se encontraron citas en el rango de fechas especificado',
                'search_parameters' => [
                    'fecha_inicio' => $params['fecha_inicio'],
                    'fecha_fin' => $params['fecha_fin'],
                    'id_medico' => $idMedico ?: 'No aplicado'
                ]
            ]);
        }

        // Formatear la respuesta
        $resultado = array_map(function($cita) {
            return [
                'id_cita' => $cita['id_cita'],
                'fecha' => $cita['fecha'],
                'hora' => $cita['hora'],
                'paciente' => $cita['nombre_paciente'],
                'medico' => $cita['nombre_medico'],
                'especialidad' => $cita['nombre_especialidad'],
                'motivo' => $cita['motivo'],
                'estado' => $cita['estado']
            ];
        }, $citas);

        return $this->jsonResponse($response, [
            'success' => true,
            'count' => count($resultado),
            'message' => 'Citas encontradas exitosamente',
            'search_parameters' => [
                'fecha_inicio' => $params['fecha_inicio'],
                'fecha_fin' => $params['fecha_fin'],
                'id_medico' => $idMedico ?: 'No aplicado'
            ],
            'citas' => $resultado
        ]);

    } catch(Exception $e) {
        error_log("Error en consulta de citas por rango: " . $e->getMessage());
        
        return $this->jsonResponse($response, [
            'success' => false,
            'message' => 'Error interno del servidor al procesar la solicitud',
            'error_details' => $e->getMessage(),
            'timestamp' => date('c')
        ], 500);
    }
}


public function consultarCitasPorMedico($request, $response) {
    try {
        $params = (array)$request->getParsedBody();
        $idMedico = $params['id_medico'] ?? null;
        $fechaInicio = $params['fecha_inicio'] ?? null;
        $fechaFin = $params['fecha_fin'] ?? null;

        // Validación básica
        if (empty($idMedico)) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Parámetro requerido faltante',
                'details' => 'Debe proporcionar el campo "id_medico" en el cuerpo de la solicitud',
                'example_request' => [
                    'id_medico' => 'ID numérico del médico',
                    'fecha_inicio' => 'YYYY-MM-DD (opcional)',
                    'fecha_fin' => 'YYYY-MM-DD (opcional)'
                ]
            ], 400);
        }

        // Validar que el ID sea numérico
        if (!is_numeric($idMedico)) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Formato de ID inválido',
                'details' => 'El ID del médico debe ser un valor numérico',
                'received' => $idMedico
            ], 400);
        }

        // Validar fechas si se proporcionan
        if ($fechaInicio || $fechaFin) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaInicio) || 
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaFin)) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'Formato de fecha inválido',
                    'expected_format' => 'YYYY-MM-DD',
                    'received' => [
                        'fecha_inicio' => $fechaInicio,
                        'fecha_fin' => $fechaFin
                    ]
                ], 400);
            }

            if ($fechaInicio > $fechaFin) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'Rango de fechas inválido',
                    'details' => 'fecha_inicio debe ser menor o igual a fecha_fin',
                    'received' => [
                        'fecha_inicio' => $fechaInicio,
                        'fecha_fin' => $fechaFin
                    ]
                ], 400);
            }
        }

        $modelo = new Cita();
        $citas = $modelo->getCitasPorIdMedico($idMedico, $fechaInicio, $fechaFin);

        if (empty($citas)) {
            return $this->jsonResponse($response, [
                'success' => true,
                'count' => 0,
                'message' => 'No se encontraron citas para el médico especificado',
                'search_parameters' => [
                    'id_medico' => $idMedico,
                    'fecha_inicio' => $fechaInicio ?: 'No aplicado',
                    'fecha_fin' => $fechaFin ?: 'No aplicado'
                ]
            ]);
        }

        // Formatear respuesta
        $resultado = array_map(function($cita) {
            return [
                'id_cita' => $cita['id_cita'],
                'fecha' => $cita['fecha'],
                'hora' => $cita['hora'],
                'paciente' => $cita['nombre_paciente'],
                'medico' => $cita['nombre_medico'],
                'especialidad' => $cita['nombre_especialidad'],
                'motivo' => $cita['motivo'],
                'estado' => $cita['estado']
            ];
        }, $citas);

        return $this->jsonResponse($response, [
            'success' => true,
            'count' => count($resultado),
            'message' => 'Citas obtenidas exitosamente',
            'citas' => $resultado
        ]);

    } catch(Exception $e) {
        error_log("Error al consultar citas por médico: " . $e->getMessage());
        return $this->jsonResponse($response, [
            'success' => false,
            'message' => 'Error al obtener citas',
            'error' => $e->getMessage(),
            'support_contact' => 'soporte@clinica.com'
        ], 500);
    }
}
}
?>