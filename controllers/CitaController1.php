<?php
require_once 'models/Cita1.php';

class CitaController1 {
    private $model;

    public function __construct() {
        $this->model = new Cita1();
    }

    public function index() {
    if (!isset($_SESSION['usuario'])) {
        header('Location: login.php');
        exit;
    }

    $id_perfil = $_SESSION['usuario']['id_perfil'];
    $id_usuario = $_SESSION['usuario']['id_usuario'];

    // Obtener parámetros de filtro si existen
    $filtroPaciente = $_GET['paciente'] ?? '';
    $filtroFechaInicio = $_GET['fecha_inicio'] ?? '';
    $filtroFechaFin = $_GET['fecha_fin'] ?? '';
    $filtroEstado = $_GET['estado'] ?? '';

    $citas = $this->model->getByPerfil($id_perfil, $id_usuario, $filtroPaciente, $filtroFechaInicio, $filtroFechaFin, $filtroEstado);
    require_once 'views/citas/inicio_cita.php';
}


    // En controllers/CitaController1.php
    public function finalizar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_cita'])) {
        $id_cita = $_POST['id_cita'];
        $descripcion = $_POST['descripcion'] ?? '';
        
        // 1. Finalizar la cita
        $this->model->finalizar($id_cita);
        
        // 2. Obtener datos para el historial
        $datosCita = $this->model->getDatosParaHistorial($id_cita);
        
        if ($datosCita) {
            // 3. Crear el historial clínico con la descripción proporcionada
            $datosHistorial = [
                'id_paciente' => $datosCita['id_paciente'],
                'id_triaje' => $datosCita['id_triaje'],
                'id_tratamiento' => $datosCita['id_tratamiento'],
                'id_cita' => $id_cita,
                'descripcion' => $descripcion
            ];
            
            $this->model->crearHistorial($datosHistorial);
            
            $_SESSION['success'] = "Cita finalizada e historial clínico creado correctamente";
        }
    }
    header('Location: index.php?accion=ver_citas');
    exit;
    }
public function generarPDFCita() {
    // Limpiar buffers de salida
    if (ob_get_length()) {
        ob_clean();
    }
    
    if (!isset($_GET['id'])) {
        header('Location: index.php?accion=ver_citas');
        exit;
    }

    $id_cita = $_GET['id'];
    $cita = $this->model->getCitaCompleta($id_cita);
    
    if (!$cita) {
        die("Error: No se encontró la cita solicitada.");
    }

    try {
        require_once __DIR__ . '/../vendor/autoload.php';
        
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        
        $dompdf = new \Dompdf\Dompdf($options);

        // Formatear datos
        $fecha_cita = isset($cita['fecha']) ? date('d/m/Y', strtotime($cita['fecha'])) : 'Fecha no disponible';
        $hora_cita = $cita['hora'] ?? 'Hora no disponible';
        $estado = $cita['estado'] ?? 'Estado no disponible';

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
            <style>
                body { font-family: Arial; font-size: 12px; line-height: 1.5; }
                h1 { color: #3a7bd5; text-align: center; margin-bottom: 10px; }
                h2 { text-align: center; margin-top: 0; color: #555; }
                h3 { color: #11998e; font-size: 14px; margin: 15px 0 5px 0; }
                h4 { color: #457b9d; font-size: 13px; margin: 12px 0 5px 0; }
                table { width: 100%; border-collapse: collapse; margin: 10px 0; }
                table, th, td { border: 1px solid #ddd; }
                th { background-color: #f5f5f5; }
                th, td { padding: 8px; text-align: left; }
                .header-info { margin-bottom: 20px; }
                .info-row { display: flex; margin-bottom: 5px; }
                .info-label { font-weight: bold; width: 150px; }
                .observaciones { background-color: #f9f9f9; padding: 10px; margin: 10px 0; border-left: 4px solid #ddd; }
                hr { border: 0.5px solid #eee; margin: 15px 0; }
                .section { margin-bottom: 15px; }
                .logo { text-align: center; margin-bottom: 15px; }
                .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #777; }
            </style>
        </head>
        <body>
            <div class="logo">
                <!-- Aquí puedes incluir un logo si lo deseas -->
                <h1>Clínica Médica</h1>
            </div>
            
            <h2>Comprobante de Cita Médica</h2>
            <hr>
            
            <div class="header-info">
                <div class="info-row">
                    <span class="info-label">Número de Cita:</span>
                    <span>#'.htmlspecialchars($id_cita).'</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Fecha de Emisión:</span>
                    <span>'.date('d/m/Y H:i').'</span>
                </div>
            </div>
            
            <div class="section">
                <h3>Información de la Cita</h3>
                <table>
                    <tr>
                        <th>Paciente</th>
                        <td>'.htmlspecialchars($cita['nombre_paciente'] ?? 'Nombre no disponible').'</td>
                    </tr>
                    <tr>
                        <th>Médico</th>
                        <td>'.htmlspecialchars($cita['nombre_medico'] ?? 'Médico no asignado').'</td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>'.$fecha_cita.'</td>
                    </tr>
                    <tr>
                        <th>Hora</th>
                        <td>'.htmlspecialchars($hora_cita).'</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>'.htmlspecialchars($estado).'</td>
                    </tr>
                    <tr>
                        <th>Motivo</th>
                        <td>'.nl2br(htmlspecialchars($cita['motivo'] ?? 'No especificado')).'</td>
                    </tr>
                </table>
            </div>';

        // Sección de diagnóstico si existe
        if (!empty($cita['id_diagnostico'])) {
            $html .= '
            <div class="section">
                <h3>Diagnóstico</h3>
                <p>'.nl2br(htmlspecialchars($cita['descripcion_diagnostico'] ?? 'No hay diagnóstico registrado')).'</p>
            </div>';
        }

        // Sección de tratamiento si existe
        if (!empty($cita['id_tratamiento'])) {
            $html .= '
            <div class="section">
                <h3>Tratamiento</h3>
                <p><strong>Nombre:</strong> '.htmlspecialchars($cita['nombre_tratamiento'] ?? 'No especificado').'</p>
                <p><strong>Descripción:</strong> '.nl2br(htmlspecialchars($cita['descripcion_tratamiento'] ?? 'No especificada')).'</p>
            </div>';
        }

        $html .= '
            <div class="footer">
                <p>Documento generado automáticamente el '.date('d/m/Y H:i').'</p>
            </div>
        </body>
        </html>';

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Generar nombre de archivo seguro
        $filename = 'cita_'.$id_cita.'_'.date('Ymd_His').'.pdf';
        
        // Enviar el PDF al navegador
        $dompdf->stream($filename, [
            'Attachment' => true,
            'compress' => true
        ]);
        exit;

    } catch (Exception $e) {
        error_log("Error al generar PDF de cita: " . $e->getMessage());
        die("Ocurrió un error al generar el PDF. Por favor intente nuevamente.");
    }
}


}
