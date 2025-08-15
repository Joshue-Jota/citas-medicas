<?php

require_once 'models/Usuario.php';

// Importar PHPMailer si ya tienes Composer instalado
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpMailer/Exception.php';
require 'phpMailer/PHPMailer.php';
require 'phpMailer/SMTP.php';

class UsuarioController {

    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function index() {
        $usuarios = $this->model->getUsuarios();
        require_once 'views/usuarios/Inicio.php';
    }

     public function crearUsu() {
    // Obtener todos los perfiles
    $perfiles = $this->model->getPerfil();
    
    // Si el usuario logueado es médico (7), paciente (8) o enfermera (9), filtrar solo paciente (8)
    if (isset($_SESSION['usuario']) && in_array($_SESSION['usuario']['id_perfil'], [7, 8, 9,2])) {
        $perfiles = array_filter($perfiles, function($perfil) {
            return $perfil['id_perfil'] == 8; // Solo paciente
        });
    }
    
    $especialidades = $this->model->getEspecialidades();
    require_once 'views/usuarios/CrearUsu.php';
}


    public function guardar_usuario($datos) {
         // Agrega la cédula a los datos
    $datos['cedula'] = $_POST['cedula'] ?? '';
        // Guardar usuario
        if ($this->model->create($datos)) {
            // Obtener el último ID insertado
            $id_usuario = $this->model->getUltimoUsuarioId();

            // Si es médico (perfil 3), guardar especialidades y disponibilidad
            if ($datos['id_perfil'] ==7) {
                // Guardar especialidades
                if (!empty($_POST['especialidades'])) {
                    foreach ($_POST['especialidades'] as $id_especialidad) {
                        $this->model->insertarEspecialidadMedico($id_usuario, $id_especialidad);
                    }
                }

                // Guardar disponibilidad
                $especialidades = $_POST['especialidad_fila'] ?? [];
                $nuevas = $_POST['nueva_especialidad'] ?? [];
                $horas_inicio = $_POST['hora_inicio_fila'] ?? [];
                $horas_fin = $_POST['hora_fin_fila'] ?? [];

                for ($i = 0; $i < count($especialidades); $i++) {
                    $id_especialidad = $especialidades[$i];
                    $nombre_nueva = trim($nuevas[$i]);

                    // Si es "otra", validar y crear
                    if ($id_especialidad === 'otra') {
                        if (empty($nombre_nueva)) continue;

                        // Validar si ya existe
                        $existe = $this->model->buscarEspecialidadPorNombre($nombre_nueva);
                        if ($existe) continue;

                        // Insertar y recuperar nuevo ID
                        $id_especialidad = $this->model->crearEspecialidad($nombre_nueva);
                    }

                    if (!$id_especialidad) continue;

                    // Insertar en tabla medico_especialidad
                    $this->model->insertarEspecialidadMedico($id_usuario, $id_especialidad);

                    $dias_key = "dia_semana_fila_" . $i;
                    $dias = $_POST[$dias_key] ?? [];

                    foreach ($dias as $dia) {
                        $this->model->insertarDisponibilidadMedico([
                            'id_medico' => $id_usuario,
                            'id_especialidad' => $id_especialidad,
                            'dia_semana' => $dia,
                            'hora_inicio' => $horas_inicio[$i],
                            'hora_fin' => $horas_fin[$i]
                        ]);
                    }
                }



            }

            // Enviar correo
            $envioExitoso = $this->enviarCredenciales($datos);

            if ($envioExitoso) {
                $mensaje = "Usuario creado y credenciales enviadas correctamente.";
            } else {
                $mensaje = "Usuario creado, pero hubo un problema al enviar las credenciales por correo.";
            }
        } else {
            $mensaje = "Error al crear el usuario.";
        }

        $usuarios = $this->model->getUsuarios();
        require_once 'views/usuarios/Inicio.php';
    }


    private function enviarCredenciales($datosUsuario) {
        try {
            $mail = new PHPMailer(true);
            
            // Configuración SMTP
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
            $mail->addAddress($datosUsuario['correo'], $datosUsuario['nombre']);

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'Bienvenido al Sistema de Citas Médicas';
            
            $loginUrl = 'http://localhost/citasmedicas/';
            $mail->Body = $this->crearCuerpoCorreo($datosUsuario, $loginUrl);
            $mail->AltBody = $this->crearCuerpoTextoPlano($datosUsuario, $loginUrl);

            return $mail->send();
        } catch (Exception $e) {
            error_log("Error al enviar correo: " . $e->getMessage());
            return false;
        }
    }

    private function crearCuerpoCorreo($datos, $loginUrl) {
        return "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #f8f9fa; padding: 10px; text-align: center; }
                    .content { padding: 20px; }
                    .credentials { background-color: #f1f1f1; padding: 15px; border-radius: 5px; }
                    .footer { margin-top: 20px; font-size: 0.9em; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Bienvenido al Sistema de Citas Médicas</h2>
                    </div>
                    <div class='content'>
                        <p>Hola {$datos['nombre']},</p>
                        <p>Tu cuenta ha sido  creada exitosamente. A continuación encontrarás tus credenciales de acceso:</p>
                        
                        <div class='credentials'>
                            <p><strong>Usuario:</strong> {$datos['correo']}</p>
                            <p><strong>Contraseña temporal:</strong> {$datos['clave']}</p>
                            <p><strong>Enlace de acceso:</strong> <a href='{$loginUrl}'>{$loginUrl}</a></p>
                        </div>
                        
                        <p>Por seguridad, te recomendamos cambiar tu contraseña después del primer inicio de sesión.</p>
                    </div>
                    <div class='footer'>
                        <p>Este es un mensaje automático, por favor no respondas a este correo.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
    }

    private function crearCuerpoTextoPlano($datos, $loginUrl) {
        return "Bienvenido al Sistema de Citas Médicas\n\n" .
            "Hola {$datos['nombre']},\n\n" .
            "Tu cuenta ha sido creada exitosamente. A continuación tus credenciales:\n\n" .
            "Usuario: {$datos['correo']}\n" .
            "Contraseña temporal: {$datos['clave']}\n" .
            "Enlace de acceso: {$loginUrl}\n\n" .
            "Por seguridad, cambia tu contraseña después del primer inicio de sesión.\n\n" .
            "Este es un mensaje automático, no respondas a este correo.";
    }

    public function editarUsu($id) {
        $usuario = $this->model->getUsuario($id);
        $perfiles = $this->model->getPerfil();
        $especialidades = $this->model->getEspecialidades();
        $esp_medico = $this->model->getEspecialidadesMedico($id);
        $disp_medico = $this->model->getDisponibilidadMedico($id);
        require_once 'views/usuarios/EditarUsu.php';
    }

    public function updateUsuario($id, $datos)
    {
        // Agrega la cédula a los datos
    $datos['cedula'] = $_POST['cedula'] ?? '';
        // 1. Actualiza datos básicos del usuario
        $this->model->update($id, $datos);

        if ($datos['id_perfil'] == 7) {
            // 2. Elimina todas las relaciones anteriores
            $this->model->eliminarEspecialidadesMedico($id);
            $this->model->eliminarDisponibilidadMedico($id);

            // 3. Vuelve a insertar las nuevas especialidades y disponibilidad
            $especialidades_nuevas = $_POST['especialidad_fila'] ?? [];
            $nuevas = $_POST['nueva_especialidad'] ?? [];
            $horas_inicio = $_POST['hora_inicio_fila'] ?? [];
            $horas_fin = $_POST['hora_fin_fila'] ?? [];

            foreach ($especialidades_nuevas as $i => $esp) {
                $id_especialidad = $esp;
                $nombre_nueva = trim($nuevas[$i]);

                if ($id_especialidad === 'otra' && $nombre_nueva !== '') {
                    if (! $this->model->buscarEspecialidadPorNombre($nombre_nueva)) {
                        $id_especialidad = $this->model->crearEspecialidad($nombre_nueva);
                    } else {
                        // Si ya existe, obtén su ID
                        $exists = $this->model->buscarEspecialidadPorNombre($nombre_nueva);
                        $id_especialidad = $exists['id_especialidad'];
                    }
                }

                // Inserta relación médico–especialidad
                $this->model->insertarEspecialidadMedico($id, $id_especialidad);

                // Inserta disponibilidad para cada día seleccionado
                $dias_key = "dias_fila_{$i}";
                $dias = $_POST[$dias_key] ?? [];
                foreach ($dias as $dia) {
                    $this->model->insertarDisponibilidadMedico([
                        'id_medico'   => $id,
                        'id_especialidad' => $id_especialidad,
                        'dia_semana'  => $dia,
                        'hora_inicio' => $horas_inicio[$i],
                        'hora_fin'    => $horas_fin[$i]
                    ]);
                }
            }
        }

        // 4. Redirige o muestra la lista
        $usuarios = $this->model->getUsuarios();
        require_once 'views/usuarios/Inicio.php';
    }


    public function eliminarUsuario($id) {
        $this->model->delete($id);
        $usuarios = $this->model->getUsuarios();
        require_once 'views/usuarios/Inicio.php';
    }

    public function recuperar() {
        require_once 'views/inicio/CambioContrasena.php';
    }

    public function procesar_recuperacion() {
        $correo = $_POST['correo'] ?? '';
        
        $usuario = $this->model->buscarPorCorreo($correo);
        
        if ($usuario) {
            $tempPassword = bin2hex(random_bytes(4)); // Genera contraseña de 8 caracteres
            
            // Enviar correo
            $envioExitoso = $this->enviarPasswordTemporal($usuario, $tempPassword);
            
            if ($envioExitoso) {
                // Guardar en texto plano y marcar como requiere cambio
                $this->model->actualizarPasswordTemporal($usuario['id_usuario'], $tempPassword);
                
                header('Location: index.php?accion=login&mensaje=Se ha enviado una contraseña temporal a tu correo');
            } else {
                header('Location: index.php?accion=recuperar&error=Error al enviar el correo');
            }
        } else {
            header('Location: index.php?accion=recuperar&error=Correo no registrado');
        }
        exit();
    }

    private function enviarPasswordTemporal($usuario, $tempPassword) {
        try {
            $mail = new PHPMailer(true);
            
            // Configuración SMTP (usa la misma que en tu envío de credenciales)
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
            $mail->addAddress($usuario['correo'], $usuario['nombre']);

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'Recuperación de contraseña';
            
            $loginUrl = 'http://localhost/citasmedicas/';
            $mail->Body = "
                <h2>Recuperación de contraseña</h2>
                <p>Hola {$usuario['nombre']},</p>
                <p>Has solicitado recuperar tu contraseña. Aquí tienes una contraseña temporal:</p>
                <p><strong>Contraseña temporal:</strong> {$tempPassword}</p>
                <p>Por seguridad, te recomendamos cambiar esta contraseña después de iniciar sesión.</p>
                <p><a href='{$loginUrl}'>Haz clic aquí para iniciar sesión</a></p>
            ";
            
            $mail->AltBody = "Recuperación de contraseña\n\n" .
                            "Hola {$usuario['nombre']},\n\n" .
                            "Tu contraseña temporal es: {$tempPassword}\n\n" .
                            "Por seguridad, cámbiala después de iniciar sesión.\n\n" .
                            "Enlace: {$loginUrl}";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Error al enviar correo de recuperación: " . $e->getMessage());
            return false;
        }
    }

    public function cambiar_password_forzado() {
        // Verificar si hay un usuario en sesión que requiera cambio
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['requiere_cambio'] != 1) {
            header('Location: /CitasMedicas/login.php');
            exit;
        }
        
        require_once 'views/inicio/CambioPasswordForzado.php';
    }

    //Cambiar para que no este hasheado
    public function procesar_cambio_forzado() {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['requiere_cambio'] != 1) {
            header('Location: /CitasMedicas/login.php');
            exit;
        }
        
        $nuevaPassword = $_POST['nueva_password'];
        $confirmPassword = $_POST['confirmar_password'];
        
        // Validaciones
        if ($nuevaPassword !== $confirmPassword) {
            header('Location: index.php?accion=cambiar_password_forzado&error=Las contraseñas no coinciden');
            exit;
        }
        
        if (strlen($nuevaPassword) < 8) {
            header('Location: index.php?accion=cambiar_password_forzado&error=La contraseña debe tener al menos 8 caracteres');
            exit;
        }
        
        $id_usuario = $_SESSION['usuario']['id_usuario'];
        
        // Actualizar en base de datos (en texto plano)
        if ($this->model->actualizarPasswordDefinitiva($id_usuario, $nuevaPassword)) {
            // Actualizar datos en sesión
            $_SESSION['usuario']['requiere_cambio'] = 0;
            $_SESSION['usuario']['clave'] = $nuevaPassword;
            
            header('Location: index.php?accion=index');
        } else {
            header('Location: index.php?accion=cambiar_password_forzado&error=Error al actualizar la contraseña');
        }
        exit;
    }



     //Nuevo
    public function crearPacienteDesdeAgenda() {
        // Obtener la cédula del parámetro GET si existe
        $cedula = $_GET['cedula'] ?? '';
        
        // Obtener solo el perfil de paciente (id_perfil = 8)
        $perfiles = array_filter($this->model->getPerfil(), function($perfil) {
            return $perfil['id_perfil'] == 8;
        });
        
        // Pasar datos a la vista
        require_once 'views/usuarios/CrearPaciente.php';
    }

    public function guardarPacienteDesdeAgenda($datos) {
        // Forzar el perfil a paciente (8)
        $datos['id_perfil'] = 8;
        $datos['estado'] = 'A';
        $datos['requiere_cambio'] = 1;
        
        // Generar contraseña temporal
        $datos['clave'] = bin2hex(random_bytes(4)); // Contraseña de 8 caracteres
        
        if ($this->model->create($datos)) {
            // Enviar correo con credenciales
            $this->enviarCredenciales($datos);
            
            header('Location: index.php?accion=citas&mensaje=Paciente creado exitosamente');
        } else {
            header('Location: index.php?accion=crear_paciente_desde_agenda&error=Error al crear paciente&cedula=' . urlencode($datos['cedula']));
        }
        exit();
    }
    


    
}
?>
