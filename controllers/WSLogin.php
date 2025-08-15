<?php
require_once __DIR__ . '/../models/LoginModel.php';
require_once __DIR__ . '/../config/Database.php';

class WSLogin {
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

    public function listarUsu($response){
        try {
            $sql = "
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
                    p.nombre as perfil
                FROM usuario u
                JOIN perfil p ON u.id_perfil = p.id_perfil
            ";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $this->jsonResponse($response, $usuarios);
            
        } catch(PDOException $e) {
            return $this->jsonResponse($response, [
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function login($request, $response) {
    // Obtener datos de dos formas posibles
    $params = (array)$request->getParsedBody();
    
    // Si no llegan datos, intenta leer el body directamente
    if (empty($params)) {
        $body = $request->getBody()->getContents();
        $params = json_decode($body, true);
    }

    // Debug avanzado
    error_log("Body recibido: " . $request->getBody()->getContents());
    error_log("Params después de parseo: " . print_r($params, true));

    $correo = $params['correo'] ?? '';
    $clave = $params['clave'] ?? '';

    if (empty($correo) || empty($clave)) {
        return $this->jsonResponse($response, [
            'success' => false,
            'message' => 'Correo y clave son requeridos',
            'debug' => [
                'raw_body' => $request->getBody()->getContents(),
                'parsed_params' => $params
            ]
        ], 400);
    }
    // En WSLogin::login()
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    return $this->jsonResponse($response, [
        'success' => false,
        'message' => 'Formato de correo electrónico inválido'
    ], 400);
}

    $modelo = new LoginModel();
    $usuario = $modelo->validarUsuario($correo, $clave);

    if (!$usuario) {
        return $this->jsonResponse($response, [
            'success' => false,
            'message' => 'Credenciales inválidas ingrese unas credenciales validas.'
        ], 401);
    }

    // Si requiere cambio de contraseña
    if ($usuario['requiere_cambio'] == 1) {
        return $this->jsonResponse($response, [
            'success' => true,
            'require_password_change' => true,
            'usuario' => [
                'id_usuario' => $usuario['id_usuario'],
                'correo' => $usuario['correo']
            ]
        ]);
    }
    // Login exitoso
    return $this->jsonResponse($response, [
        'success' => true,
        'require_password_change' => false,
        'usuario' => $usuario
    ]);
}

    public function cambiarClave($request, $response) {
    try {
        $params = (array)$request->getParsedBody();
        
        // Validar datos requeridos
        $camposRequeridos = ['id_usuario', 'clave_actual', 'clave_nueva', 'clave_confirmacion'];
        foreach ($camposRequeridos as $campo) {
            if (empty($params[$campo])) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => "El campo $campo es requerido"
                ], 400);
            }
        }

        // Verificar que las nuevas claves coincidan
        if ($params['clave_nueva'] !== $params['clave_confirmacion']) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Las contraseñas nuevas no coinciden'
            ], 400);
        }

        // 1. Validar usuario y contraseña actual
        $modelo = new LoginModel();
        $usuario = $modelo->validarUsuarioPorId(
            $params['id_usuario'],
            $params['clave_actual']
        );

        if (!$usuario) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Credenciales actuales inválidas'
            ], 401);
        }

        // 2. Actualizar contraseña
        $actualizado = $modelo->actualizarClave(
            $params['id_usuario'],
            $params['clave_nueva']
        );

        if (!$actualizado) {
            throw new Exception('Error al actualizar la contraseña');
        }

        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'Contraseña actualizada exitosamente'
        ]);

    } catch(Exception $e) {
        return $this->jsonResponse($response, [
            'success' => false,
            'message' => 'Error en el servidor: ' . $e->getMessage()
        ], 500);
    }
}



    
}