<?php
use Slim\Factory\AppFactory;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

require __DIR__ . '/vendor/autoload.php';
require_once 'config/Database.php';

// 1. Primero inicializa la conexión a la BD
$database = new Database();
$conn = $database->getConnection();

// 2. Luego carga los controladores (que necesitan $conn)
require_once 'controllers/WSLogin.php';
require_once 'controllers/WSHistorialClinico.php';
require_once 'controllers/WSCita.php';

// 3. Crea la instancia de la aplicación
$app = AppFactory::create();
$app->setBasePath('/CitasMedicas');

// 4. Inicializa los controladores con la conexión
$loginController = new WSLogin($conn);
$historialController = new WSHistorialClinico($conn);
$citaController = new WSCita($conn);

// Middleware para parsear JSON
$app->add(function ($request, $handler) {
    $contentType = $request->getHeaderLine('Content-Type');

    if (strpos($contentType, 'application/json') !== false) {
        $contents = json_decode(file_get_contents('php://input'), true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $request = $request->withParsedBody($contents);
        }
    }

    return $handler->handle($request);
});

// ======= RUTAS ======= //

// Ruta para listar usuarios
$app->get('/api/usuarios', function ($request, $response) use ($loginController) {
    return $loginController->listarUsu($response);
});

// Ruta de login
$app->post('/api/login', function ($request, $response) use ($loginController) {
    return $loginController->login($request, $response);
});

// Cambio de contraseña
$app->post('/api/cambiar-clave', function ($request, $response) use ($loginController) {
    return $loginController->cambiarClave($request, $response);
});

// Búsqueda de historial por cédula
$app->post('/api/historial/cedula', function ($request, $response) use ($historialController) {
    return $historialController->buscarPorCedula($request, $response);
});

// Consulta de citas por especialidad/médico
$app->post('/api/citas/consultar', function ($request, $response) use ($citaController) {
    return $citaController->consultarCitas($request, $response);
});

//consultar citas por rango de fechas
$app->post('/citas/rango-fechas', [WSCita::class, 'consultarCitasPorRangoFechas']);

//consultar citas a un solo medico
$app->post('/citas/medico', [WSCita::class, 'consultarCitasPorMedico']);

$app->run();