<?php
require_once __DIR__ . '/../models/HistorialModel.php';
require_once __DIR__ . '/../config/Database.php';

class WSHistorialClinico {
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function jsonResponse($response, $data, $status = 200){
        $payload = json_encode($data);
        $response->getBody()->write($payload);
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status); 
    }
    public function buscarPorCedula($request, $response) {
        try {
            $params = (array)$request->getParsedBody();
            $cedula = $params['cedula'] ?? '';
            // Podrías agregar en WSHistorialClinico::buscarPorCedula()
            if (!preg_match('/^[0-9]{10}$/', $cedula)) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'Formato de cédula inválido',
                    'expected_format' => '10 dígitos numéricos'
                ], 400);
            }
            if (empty($cedula)) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'El parámetro cédula es requerido'
                ], 400);
            }

            $modelo = new HistorialModel();
            
            // 1. Buscar paciente por cédula
            $paciente = $modelo->getPacientePorCedula($cedula);
            
            if (!$paciente) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'No se encontró paciente con esa cédula'
                ], 404);
            }

            // 2. Obtener historial completo
            $historial = $modelo->getHistorialCompleto($paciente['id_usuario']);

            return $this->jsonResponse($response, [
                'success' => true,
                'paciente' => [
                    'id_usuario' => $paciente['id_usuario'],
                    'nombre' => $paciente['nombre'],
                    'correo' => $paciente['correo']
                ],
                'historial' => $historial
            ]);

        } catch(Exception $e) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Error en el servidor: ' . $e->getMessage()
            ], 500);
        }
    }

}
?>