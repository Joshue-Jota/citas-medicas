<?php
require_once 'models/HistorialModel.php';

class HistorialController {
    private $model;

    public function __construct() {
        $this->model = new HistorialModel();
    }

    // En HistorialController.php
    public function index() {
        $pacientes = $this->model->getPacientes(); // Opcional, si aún lo necesitas
        $historial = [];
        $pacienteSeleccionado = null;
        $mensajeError = null;

        if (isset($_GET['cedula']) && !empty($_GET['cedula'])) {
            $cedula = $_GET['cedula'];
            $paciente = $this->model->getPacientePorCedula($cedula);
            
            if ($paciente) {
                $id_paciente = $paciente['id_usuario'];
                $historial = $this->model->getHistorialCompleto($id_paciente);
                $pacienteSeleccionado = $id_paciente;
            } else {
                $mensajeError = "No se encontró un paciente con esa cédula.";
            }
        }

        require_once 'views/historial/index.php';
    }
    public function generarPDFIndividual() {
    // Limpiar buffers de salida
    if (ob_get_length()) {
        ob_clean();
    }
    
    if (!isset($_POST['id_historial'])) {
        header('Location: index.php?accion=ver_historial');
        exit;
    }

    $id_historial = $_POST['id_historial'];
    $registro = $this->model->getHistorialIndividual($id_historial);
    
    // Verificar si se obtuvo el registro correctamente
    if (!$registro || !is_array($registro)) {
        die("Error: No se encontró el registro del historial solicitado.");
    }

    try {
        require_once __DIR__ . '/../vendor/autoload.php';
        
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        
        $dompdf = new \Dompdf\Dompdf($options);

        // Validar y formatear los datos
        $nombre_paciente = $registro['nombre_paciente'] ?? 'Nombre no disponible';
        $fecha_historial = isset($registro['fecha_historial']) ? date('d/m/Y H:i', strtotime($registro['fecha_historial'])) : 'Fecha no disponible';
        $descripcion = $registro['descripcion_historial'] ?? 'Descripción no disponible';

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
                .observaciones { background-color: #f9f9f9; padding: 10px; margin: 10px 0; border-left: 4px solid #ddd; }
                hr { border: 0.5px solid #eee; margin: 15px 0; }
                .section { margin-bottom: 15px; }
            </style>
        </head>
        <body>
            <h1>Registro Clínico Individual</h1>
            <h2>'.htmlspecialchars($nombre_paciente).'</h2>
            <hr>
            
            <div class="section">
                <h3>'.$fecha_historial.'</h3>
                <p><strong>Descripción:</strong> '.htmlspecialchars($descripcion).'</p>
            </div>';

        // Sección de cita
        if (!empty($registro['motivo_cita'])) {
            $html .= '
            <div class="section">
                <h4>Información de Cita</h4>
                <p>'.nl2br(htmlspecialchars($registro['motivo_cita'])).'</p>';
            
            if (!empty($registro['fecha_cita'])) {
                $fecha_cita = date('d/m/Y H:i', strtotime($registro['fecha_cita']));
                $html .= '<p><strong>Fecha de Cita:</strong> '.$fecha_cita.'</p>';
            }
            $html .= '</div>';
        }

        // Sección de triaje
        if (!empty($registro['id_triaje'])) {
            $html .= '
            <div class="section">
                <h4>Signos Vitales</h4>
                <table>
                    <tr><th>Parámetro</th><th>Valor</th></tr>
                    <tr><td>Presión Arterial</td><td>'.htmlspecialchars($registro['presion_arterial'] ?? 'N/A').'</td></tr>
                    <tr><td>Frecuencia Respiratoria</td><td>'.htmlspecialchars($registro['frecuencia_respiratoria'] ?? 'N/A').' rpm</td></tr>
                    <tr><td>Saturación O2</td><td>'.htmlspecialchars($registro['saturacion_oxigeno'] ?? 'N/A').' %</td></tr>
                    <tr><td>Frecuencia Cardiaca</td><td>'.htmlspecialchars($registro['frecuencia_cardiaca'] ?? 'N/A').' bpm</td></tr>
                </table>';
            
            if (!empty($registro['observaciones_triaje'])) {
                $html .= '
                <div class="observaciones">
                    <h5>Observaciones</h5>
                    <p>'.nl2br(htmlspecialchars($registro['observaciones_triaje'])).'</p>
                </div>';
            }
            $html .= '</div>';
        }

        // Sección de diagnóstico
        if (!empty($registro['id_diagnostico'])) {
            $html .= '
            <div class="section">
                <h4>Diagnóstico Médico</h4>
                <p>'.nl2br(htmlspecialchars($registro['descripcion_diagnostico'] ?? 'N/A')).'</p>';
            
            if (!empty($registro['descripcion_diagnostico']) && $registro['descripcion_diagnostico'] != 'N/A') {
    $html .= '
    <div class="observaciones">
        <h5>Detalles del Diagnóstico</h5>
        <p>'.nl2br(htmlspecialchars($registro['descripcion_diagnostico'])).'</p>
    </div>';
}
            $html .= '</div>';
        }

        // Sección de tratamiento
        if (!empty($registro['id_tratamiento'])) {
            $html .= '
            <div class="section">
                <h4>Plan de Tratamiento</h4>
                <table>
                    <tr><th>Detalle</th><th>Información</th></tr>
                    <tr><td>Tratamiento</td><td>'.htmlspecialchars($registro['nombre_tratamiento'] ?? 'No especificado').'</td></tr>
                    <tr><td>Duración</td><td>'.htmlspecialchars($registro['duracion'] ?? 'No especificada').'</td></tr>
                    <tr><td>Inicio</td><td>'.(!empty($registro['fecha_inicio']) ? date('d/m/Y', strtotime($registro['fecha_inicio'])) : 'No especificada').'</td></tr>
                    <tr><td>Fin</td><td>'.(!empty($registro['fecha_fin']) ? date('d/m/Y', strtotime($registro['fecha_fin'])) : 'No especificada').'</td></tr>
                </table>
                <p><strong>Descripción:</strong> '.nl2br(htmlspecialchars($registro['descripcion_tratamiento'] ?? 'No especificada')).'</p>';
            
            if (!empty($registro['observaciones'])) {
                $html .= '
                <div class="observaciones">
                    <h5>Observaciones Médicas</h5>
                    <p>'.nl2br(htmlspecialchars($registro['observaciones'])).'</p>
                </div>';
            }
            $html .= '</div>';
        }

        $html .= '
        </body>
        </html>';

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Generar nombre de archivo seguro
        $filename = 'historial_'.preg_replace('/[^a-z0-9]/i', '_', $nombre_paciente).'_'.date('Ymd_His').'.pdf';
        
        // Enviar el PDF al navegador
        $dompdf->stream($filename, [
            'Attachment' => true,
            'compress' => true
        ]);
        exit;

    } catch (Exception $e) {
        // Manejo de errores más detallado
        error_log("Error al generar PDF: " . $e->getMessage());
        die("Ocurrió un error al generar el PDF. Por favor intente nuevamente.");
    }
}
}